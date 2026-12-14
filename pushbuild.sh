#!/usr/bin/env bash
#
# pushbuild.sh - rilis Loftide: build aset, commit source, lalu kirim ke prod
# lewat commit build khusus yang memuat public/build (force add).
#
# Kenapa begini:
#   public/build ada di .gitignore, jadi hasil build tidak pernah ikut commit
#   ke GitHub. Script ini membuat satu commit tambahan yang hanya dikirim ke
#   remote prod. GitHub tetap bersih tanpa artefak build.
#
# Alur:
#   1. npm run build (public/build dibuat di lokal).
#   2. Commit perubahan source ke branch aktif.
#   3. Push commit source ke GitHub (tanpa build).
#   4. Buat commit build dengan force add public/build. Commit ini memakai
#      commit source + commit prod terakhir sebagai induk, jadi push ke
#      prod/main selalu fast-forward (tidak perlu force push).
#   5. Cek situs produksi sudah memakai file CSS hasil build baru.
#
# Contoh:
#   bash pushbuild.sh -m "fix: rapikan chevron"
#   bash pushbuild.sh -m "feat: paket baru" --to-main
#   bash pushbuild.sh --no-build -m "deploy ulang aset"
#   bash pushbuild.sh --dry-run -m "tes"
#
# Windows, lewat Git Bash:
#   "C:\Program Files\Git\bin\bash.exe" pushbuild.sh -m "pesan commit"
#
set -Eeuo pipefail

# ---------------------------------------------------------------------------
# Konfigurasi. Semua bisa ditimpa lewat environment variable.
# ---------------------------------------------------------------------------
ORIGIN_REMOTE="${ORIGIN_REMOTE:-origin}"
PROD_REMOTE="${PROD_REMOTE:-prod}"
PROD_BRANCH="${PROD_BRANCH:-main}"
MAIN_BRANCH="${MAIN_BRANCH:-main}"
DEPLOY_BRANCH="${DEPLOY_BRANCH:-build-prod}"
BUILD_DIR="${BUILD_DIR:-public/build}"
PUBLIC_URL="${PUBLIC_URL:-https://loftide.com/}"
PROD_REMOTE_HINT="${PROD_REMOTE_HINT:-ssh://loftidec@loftide.com:6699/home/loftidec/loftide.com}"

# ---------------------------------------------------------------------------
# Pilihan
# ---------------------------------------------------------------------------
MSG=""
ASSUME_YES=0
DO_BUILD=1
DO_GITHUB=1
DO_PROD=1
DO_VERIFY=1
DO_TO_MAIN=0
DRY_RUN=0

step() { printf '\n== %s\n' "$*"; }
ok()   { printf '   [ok] %s\n' "$*"; }
warn() { printf '   [!]  %s\n' "$*" >&2; }
die()  { printf '\n[gagal] %s\n' "$*" >&2; exit 1; }

usage() {
    cat <<'EOF'
Pemakaian: bash pushbuild.sh [opsi]

Opsi:
  -m, --message "teks"   Pesan commit. Default: "chore: rilis <tanggal jam>".
      --to-main          Push commit source ke origin/main juga (biasanya main
                         dilindungi, jadi bisa ditolak).
      --no-build         Lewati npm run build; pakai public/build yang ada.
      --no-github        Jangan push commit source ke GitHub.
      --no-prod          Jangan buat/push commit build ke prod.
      --no-verify        Lewati pengecekan HTTP situs produksi.
      --prod-branch N    Branch yang di-checkout di server prod. Default: main.
      --dry-run          Tampilkan rencana, tidak mengubah apa pun.
  -y, --yes              Jangan minta konfirmasi.
  -h, --help             Tampilkan bantuan ini.

Environment:
  ORIGIN_REMOTE (origin), PROD_REMOTE (prod), PROD_BRANCH (main),
  MAIN_BRANCH (main), DEPLOY_BRANCH (build-prod), BUILD_DIR (public/build),
  PUBLIC_URL (https://loftide.com/)

Password SSH:
  Script tidak memakai BatchMode, jadi kalau server meminta password, ketik
  langsung di terminal (input tidak terlihat). Password bisa diminta dua kali:
  saat cek akses (fetch) dan saat push. Supaya tidak diminta sama sekali,
  pakai SSH key: ssh-copy-id -p 6699 loftidec@loftide.com
EOF
}

while [ $# -gt 0 ]; do
    case "$1" in
        -m|--message) [ $# -ge 2 ] || die "Opsi $1 butuh teks pesan."; MSG="$2"; shift 2 ;;
        --to-main)    DO_TO_MAIN=1; shift ;;
        --no-build)   DO_BUILD=0; shift ;;
        --no-github)  DO_GITHUB=0; shift ;;
        --no-prod)    DO_PROD=0; shift ;;
        --no-verify)  DO_VERIFY=0; shift ;;
        --prod-branch) [ $# -ge 2 ] || die "Opsi $1 butuh nama branch."; PROD_BRANCH="$2"; shift 2 ;;
        --dry-run)    DRY_RUN=1; shift ;;
        -y|--yes)     ASSUME_YES=1; shift ;;
        -h|--help)    usage; exit 0 ;;
        *)            die "Opsi tidak dikenal: $1 (pakai --help)." ;;
    esac
done

# ---------------------------------------------------------------------------
# Pemeriksaan awal
# ---------------------------------------------------------------------------
command -v git >/dev/null 2>&1 || die "git tidak ditemukan di PATH."
git rev-parse --is-inside-work-tree >/dev/null 2>&1 || die "Script harus dijalankan di dalam repo Git."

cd "$(git rev-parse --show-toplevel)"

# Identitas commit wajib ada. Kalau kosong (mis. config global tidak terbaca
# oleh shell yang dipakai), isi dari commit terakhir repo ini supaya commit
# tidak gagal di tengah jalan setelah build.
if ! git var GIT_AUTHOR_IDENT >/dev/null 2>&1; then
    if git rev-parse --verify --quiet HEAD >/dev/null; then
        fallback_name="$(git log -1 --format='%an')"
        fallback_email="$(git log -1 --format='%ae')"
        if [ -n "$fallback_name" ] && [ -n "$fallback_email" ]; then
            git config --local user.name "$fallback_name"
            git config --local user.email "$fallback_email"
            ok "Identitas git diisi dari commit terakhir: $fallback_name <$fallback_email>"
        fi
    fi
    if ! git var GIT_AUTHOR_IDENT >/dev/null 2>&1; then
        die "Identitas git belum diatur, commit tidak bisa dibuat. Jalankan salah satu:
     git config --local  user.name \"Nama Anda\"
     git config --local  user.email \"email@anda\"
   atau dengan --global. Setelah itu ulangi script ini."
    fi
fi

for state in MERGE_HEAD REBASE_HEAD CHERRY_PICK_HEAD; do
    [ -e ".git/$state" ] && die "Masih ada proses $state yang belum selesai. Selesaikan dulu."
done
git ls-files --unmerged | grep -q . && die "Ada file konflik (unmerged). Selesaikan konflik dulu."

CURRENT_BRANCH="$(git symbolic-ref --quiet --short HEAD 2>/dev/null || true)"
[ -n "$CURRENT_BRANCH" ] || die "Sedang detached HEAD (atau repo belum punya commit di branch). Pindah ke branch dulu."

PUSH_BRANCH="$CURRENT_BRANCH"
[ "$DO_TO_MAIN" -eq 1 ] && PUSH_BRANCH="$MAIN_BRANCH"

[ -z "$MSG" ] && MSG="chore: rilis $(date '+%Y-%m-%d %H:%M')"

step "Rencana rilis"
printf '   Branch aktif : %s\n' "$CURRENT_BRANCH"
printf '   Pesan commit : %s\n' "$MSG"
printf '   GitHub       : %s\n' "$([ "$DO_GITHUB" -eq 1 ] && echo "$ORIGIN_REMOTE/$PUSH_BRANCH (source saja)" || echo "dilewati")"
printf '   Prod         : %s\n' "$([ "$DO_PROD" -eq 1 ] && echo "$PROD_REMOTE/$PROD_BRANCH (source + build)" || echo "dilewati")"
printf '   Build        : %s\n' "$([ "$DO_BUILD" -eq 1 ] && echo "ya" || echo "dilewati")"
printf '   Branch build : %s (lokal saja, tidak pernah ke GitHub)\n' "$DEPLOY_BRANCH"
if [ "$DO_PROD" -eq 1 ]; then
    printf '   Password SSH : hanya bila server memintanya (saat cek akses dan push)\n'
fi

if [ "$CURRENT_BRANCH" != "$MAIN_BRANCH" ] && [ "$DO_TO_MAIN" -eq 0 ] && [ "$DO_GITHUB" -eq 1 ]; then
    warn "Branch aktif bukan $MAIN_BRANCH. GitHub $MAIN_BRANCH tidak ikut ter-update; pakai --to-main bila ingin sekalian push ke $MAIN_BRANCH."
fi

if [ "$DRY_RUN" -eq 1 ]; then
    step "Dry run"
    printf '   $ npm run build\n'
    printf '   $ git add -A && git commit -m "%s"\n' "$MSG"
    printf '   $ git push %s HEAD:refs/heads/%s\n' "$ORIGIN_REMOTE" "$PUSH_BRANCH"
    printf '   $ git add -f %s (index sementara)\n' "$BUILD_DIR"
    printf '   $ git commit-tree <tree source + build> -p HEAD -p %s/%s\n' "$PROD_REMOTE" "$PROD_BRANCH"
    printf '   $ git push %s <commit build>:refs/heads/%s\n' "$PROD_REMOTE" "$PROD_BRANCH"
    exit 0
fi

# Pastikan remote prod bisa dijangkau sebelum build/commit, supaya kegagalan
# login tidak terjadi setelah repo diubah dan GitHub sudah ter-push.
# fetch ini sekaligus menyegarkan ref prod, jadi tidak perlu fetch ulang.
PROD_FETCHED=0
if [ "$DO_PROD" -eq 1 ]; then
    step "Cek akses remote $PROD_REMOTE"
    PROD_URL="$(git remote get-url "$PROD_REMOTE" 2>/dev/null || true)"
    [ -n "$PROD_URL" ] || die "Remote $PROD_REMOTE belum ada. Jalankan: git remote add prod $PROD_REMOTE_HINT"

    # Jangan pakai BatchMode: ssh boleh menanyakan password dan Anda mengetiknya.
    # ConnectTimeout hanya membatasi kalau host benar-benar tidak merespons.
    [ -n "${GIT_SSH_COMMAND:-}" ] || export GIT_SSH_COMMAND="ssh -o ConnectTimeout=15"

    printf '   Menghubungi %s\n' "$PROD_URL"
    printf '   Kalau muncul permintaan password SSH, ketik sekarang (input tidak terlihat).\n'

    if git fetch "$PROD_REMOTE" --prune; then
        PROD_FETCHED=1
        ok "Remote prod bisa diakses, daftar branch prod sudah disegarkan"
    else
        die "Gagal mengakses $PROD_REMOTE ($PROD_URL).
   Periksa: password/SSH key ditolak, host atau port salah, atau jaringan mati.
   Pilihan lain:
     - jalankan script dari mesin yang punya akses SSH ke server, atau
     - pakai --no-prod untuk push source ke GitHub saja, lalu upload
       folder $BUILD_DIR secara manual (mis. lewat FTP/cPanel)."
    fi
fi

if [ "$ASSUME_YES" -eq 0 ]; then
    [ -t 0 ] || die "Tidak ada terminal untuk konfirmasi. Jalankan dengan -y."
    printf '\nLanjut? [y/N] '
    read -r answer
    case "$answer" in
        y|Y|ya|YA) ;;
        *) die "Dibatalkan, tidak ada yang diubah." ;;
    esac
fi

# ---------------------------------------------------------------------------
# 1. Build aset
# ---------------------------------------------------------------------------
if [ "$DO_BUILD" -eq 1 ]; then
    step "Build aset"
    command -v npm >/dev/null 2>&1 || die "npm tidak ditemukan. Pakai --no-build atau pasang Node.js."

    # public/hot membuat Laravel memanggil dev server Vite; jangan ikut terpasang.
    rm -f public/hot

    if [ ! -d node_modules ]; then
        ok "node_modules belum ada, menjalankan npm ci"
        npm ci --no-audit --no-fund
    fi

    npm run build
    ok "Build selesai"
else
    warn "Build dilewati (--no-build)."
fi

[ -f "$BUILD_DIR/manifest.json" ] || die "$BUILD_DIR/manifest.json tidak ada. Jalankan tanpa --no-build dulu."

# ---------------------------------------------------------------------------
# 2. Commit source (tanpa build)
# ---------------------------------------------------------------------------
step "Commit source"
git add -A

if git diff --cached --quiet; then
    ok "Tidak ada perubahan source untuk di-commit."
else
    if git diff --cached --name-only | grep -q "^${BUILD_DIR%/}/"; then
        die "Ada file $BUILD_DIR yang ikut staged. Batalkan dengan: git restore --staged $BUILD_DIR"
    fi
    if git diff --cached --name-only | grep -qx "public/hot"; then
        die "public/hot ikut staged. Hapus dulu: git restore --staged public/hot && rm -f public/hot"
    fi

    count="$(git diff --cached --name-only | wc -l | tr -d ' ')"
    ok "$count file berubah"
    git commit -m "$MSG"
fi

SRC="$(git rev-parse HEAD)"
SRC_SHORT="$(git rev-parse --short HEAD)"
ok "Commit source: $SRC_SHORT $(git log -1 --pretty=%s)"

# ---------------------------------------------------------------------------
# 3. Push source ke GitHub
# ---------------------------------------------------------------------------
if [ "$DO_GITHUB" -eq 1 ]; then
    step "Push source ke $ORIGIN_REMOTE/$PUSH_BRANCH"

    if git remote get-url "$ORIGIN_REMOTE" >/dev/null 2>&1; then
        git fetch "$ORIGIN_REMOTE" --quiet || warn "Gagal fetch $ORIGIN_REMOTE, memakai ref lokal."

        REMOTE_REF="refs/remotes/$ORIGIN_REMOTE/$PUSH_BRANCH"
        if git rev-parse --verify --quiet "$REMOTE_REF" >/dev/null; then
            if ! git merge-base --is-ancestor "$REMOTE_REF" "$SRC"; then
                die "Branch $PUSH_BRANCH di $ORIGIN_REMOTE punya commit yang belum ada di lokal. Jalankan git pull --rebase dulu."
            fi
        fi

        git push "$ORIGIN_REMOTE" "$SRC:refs/heads/$PUSH_BRANCH"
        ok "Commit source terkirim (tanpa build)."
    else
        warn "Remote $ORIGIN_REMOTE tidak ada, push GitHub dilewati."
    fi
else
    warn "Push GitHub dilewati (--no-github)."
fi

# ---------------------------------------------------------------------------
# 4. Buat commit build dan push ke prod
# ---------------------------------------------------------------------------
if [ "$DO_PROD" -eq 1 ]; then
    step "Siapkan commit build"

    git remote get-url "$PROD_REMOTE" >/dev/null 2>&1 \
        || die "Remote $PROD_REMOTE belum ada. Jalankan: git remote add prod $PROD_REMOTE_HINT"

    if [ "$PROD_FETCHED" -eq 1 ]; then
        ok "Memakai ref prod dari cek akses tadi"
    else
        git fetch "$PROD_REMOTE" --quiet || warn "Gagal fetch $PROD_REMOTE, memakai ref lokal. Pastikan prod terakhir sudah di-fetch."
    fi

    BASE_REF="refs/remotes/$PROD_REMOTE/$PROD_BRANCH"
    BASE=""
    if git rev-parse --verify --quiet "$BASE_REF" >/dev/null; then
        BASE="$(git rev-parse "$BASE_REF")"
        ok "Prod terakhir: $(git rev-parse --short "$BASE") $(git log -1 --pretty=%s "$BASE")"
    else
        warn "Branch $PROD_BRANCH di prod belum ada, commit build akan membuatnya."
    fi

    # Tree = isi commit source + public/build. Dibuat lewat index sementara,
    # jadi index dan branch aktif tidak tersentuh.
    TMP_INDEX="$(mktemp "${TMPDIR:-/tmp}/pushbuild-index.XXXXXX")"
    rm -f "$TMP_INDEX"
    trap 'rm -f "$TMP_INDEX"' EXIT

    GIT_INDEX_FILE="$TMP_INDEX" git read-tree "$SRC"
    GIT_INDEX_FILE="$TMP_INDEX" git add -f "$BUILD_DIR"
    TREE="$(GIT_INDEX_FILE="$TMP_INDEX" git write-tree)"

    DEPLOY_MSG="build: aset produksi $(date '+%Y-%m-%d %H:%M') [source $SRC_SHORT]"

    if [ -n "$BASE" ] && ! git merge-base --is-ancestor "$BASE" "$SRC"; then
        # Prod punya commit build sebelumnya; jadikan induk kedua supaya
        # push tetap fast-forward.
        DEPLOY="$(git commit-tree "$TREE" -p "$SRC" -p "$BASE" -m "$DEPLOY_MSG")"
    else
        DEPLOY="$(git commit-tree "$TREE" -p "$SRC" -m "$DEPLOY_MSG")"
    fi

    if [ "$DEPLOY_BRANCH" != "$CURRENT_BRANCH" ]; then
        git update-ref "refs/heads/$DEPLOY_BRANCH" "$DEPLOY"
        ok "Branch lokal $DEPLOY_BRANCH -> $(git rev-parse --short "$DEPLOY")"
    else
        warn "Branch $DEPLOY_BRANCH sedang aktif, ref lokal tidak diubah."
    fi

    step "Push ke $PROD_REMOTE/$PROD_BRANCH"
    if ! git push "$PROD_REMOTE" "$DEPLOY:refs/heads/$PROD_BRANCH"; then
        die "Push ke prod ditolak. Biasanya karena prod sudah bergerak sejak fetch, atau server menolak update branch yang sedang checkout. Jalankan git fetch $PROD_REMOTE lalu ulangi; di server bisa dipakai receive.denyCurrentBranch=updateInstead atau hook post-receive."
    fi
    ok "Prod sekarang berisi source + build ($(git rev-parse --short "$DEPLOY"))."
else
    warn "Deploy prod dilewati (--no-prod)."
fi

# ---------------------------------------------------------------------------
# 5. Verifikasi situs
# ---------------------------------------------------------------------------
if [ "$DO_VERIFY" -eq 1 ] && [ "$DO_PROD" -eq 1 ]; then
    step "Verifikasi produksi"
    if command -v curl >/dev/null 2>&1; then
        CSS_FILE="$(grep -o 'assets/app-[A-Za-z0-9_-]*\.css' "$BUILD_DIR/manifest.json" | head -n1 || true)"
        if [ -z "$CSS_FILE" ]; then
            warn "Tidak bisa membaca nama file CSS dari manifest."
        else
            ok "CSS hasil build: $CSS_FILE"
            attempt=0
            while :; do
                attempt=$((attempt + 1))
                html="$(curl -fsS -m 20 -H 'Cache-Control: no-cache' "$PUBLIC_URL" 2>/dev/null || true)"
                if printf '%s' "$html" | grep -q "$CSS_FILE"; then
                    ok "Situs sudah memakai $CSS_FILE"
                    break
                fi
                if [ "$attempt" -ge 6 ]; then
                    warn "Situs belum menunjuk $CSS_FILE setelah $attempt percobaan. Cek manual (mungkin cache halaman)."
                    break
                fi
                sleep 3
            done
        fi
    else
        warn "curl tidak ada, verifikasi HTTP dilewati."
    fi
fi

# ---------------------------------------------------------------------------
# Ringkasan
# ---------------------------------------------------------------------------
step "Selesai"
printf '   Source : %s di %s/%s\n' \
    "$SRC_SHORT" \
    "$([ "$DO_GITHUB" -eq 1 ] && echo "$ORIGIN_REMOTE" || echo "(tidak dipush)")" \
    "$([ "$DO_GITHUB" -eq 1 ] && echo "$PUSH_BRANCH" || echo "-")"
printf '   Build  : %s (branch lokal %s)\n' \
    "$([ "$DO_PROD" -eq 1 ] && git rev-parse --short "$DEPLOY" || echo "-")" \
    "$DEPLOY_BRANCH"
printf '   Prod   : %s\n' "$([ "$DO_PROD" -eq 1 ] && echo "$PROD_REMOTE/$PROD_BRANCH" || echo "dilewati")"
printf '   Catatan: commit build tidak pernah dikirim ke GitHub.\n'
