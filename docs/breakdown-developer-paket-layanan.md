# Breakdown Developer — Paket Layanan & Alur Pesanan

Dokumen ini menerjemahkan `docs/paket-layanan.md` menjadi daftar kerja teknis yang bisa langsung dieksekusi. Urutannya dibuat supaya tiap fase bisa dirilis sendiri dan tidak menunggu semua selesai.

Status awal: halaman `/layanan` belum ada, form pesanan belum ada, data inquiry belum menyimpan paket/anggaran/tenggat/lampiran, dan label paket belum dipakai di tiket support.

---

## 0. Keputusan yang harus selesai sebelum coding

Sebagian pekerjaan bisa jalan tanpa ini, tapi harga dan isi form tidak bisa final.

| # | Keputusan | Pemilik | Dipakai di |
|---|---|---|---|
| 1 | Harga "mulai dari" tiap paket | Pemilik | Kartu paket, tabel, meta description |
| 2 | Daftar rentang anggaran (mis. < 2 jt, 2–5 jt, 5–15 jt, > 15 jt) | Pemilik | Dropdown form pesanan |
| 3 | Siapa yang menerima dan menindaklanjuti pesanan baru | Pemilik | Notifikasi email, SLA, dashboard |
| 4 | Apakah pakai pembayaran online sekarang | Pemilik | Status pesanan, halaman konfirmasi |
| 5 | Apakah alamat email pengirim pesanan harus diverifikasi (double opt-in) | Pemilik + developer | Fase 6 |

Rekomendasi: mulai tanpa payment gateway (penawaran manual), tapi status pesanan disiapkan supaya pembayaran bisa ditambah tanpa membongkar alur.

---

## 1. Fondasi data dan label

Tujuan: satu sumber kebenaran untuk nama paket, supaya dropdown, badge, filter, dan laporan tidak pernah beda tulisan.

### 1.1 Enum paket layanan

Buat `app/Enums/ServicePackage.php`:

| Case | Value | Label tampil |
|---|---|---|
| `BantuanTugas` | `bantuan-tugas` | Bantuan & Tugas |
| `DesainBrand` | `desain-brand` | Desain & Brand |
| `AplikasiProfesional` | `aplikasi-profesional` | Aplikasi Profesional |
| `Vendor` | `vendor` | Sewa sebagai Vendor |
| `BelumYakin` | `belum-yakin` | Belum yakin, mohon arahan |

Method minimal: `label()`, `shortDescription()`, `ctaLabel()`. Nilai sistem huruf kecil dengan tanda hubung, label tampil tidak disimpan di database.

### 1.2 Tabel `orders` (baru)

Rekomendasi: tabel terpisah, bukan menambah kolom ke `inquiries`. Alasannya: pesanan punya pipeline, lampiran, laporan per paket, dan nanti pembayaran. Inbox tetap khusus pertanyaan.

Kolom:

- `id`, `reference_code` (unik, mis. `ORD-8F3K2A`)
- `name`, `email`, `email_verified_at` (nullable), `whatsapp` (nullable)
- `package` (string, nilai enum), `goal` (text), `budget_range` (string), `target_date` (date, nullable)
- `consent_at` (timestamp)
- `status` (string, default `baru`)
- `source` (string, default `website`), `utm_source`, `utm_medium`, `utm_campaign` (nullable)
- `internal_note` (text, nullable)
- `timestamps`

Enum `app/Enums/OrderStatus.php`: `Baru`, `Dihubungi`, `PenawaranDikirim`, `Deal`, `Batal`. Tambah `MenungguPembayaran` nanti kalau payment masuk.

### 1.3 Lampiran pesanan

Tabel `order_attachments`: `id`, `order_id`, `path`, `original_name`, `mime_type`, `size`, `timestamps`.

Simpan di disk privat (`local`), bukan `public`, karena brief klien bisa berisi data sensitif. Unduh lewat route dashboard yang dicek `auth`, jangan taruh URL langsung.

### 1.4 Kolom paket di tiket support

Tambahkan migrasi `package` (string, nullable) ke `support_tickets`. Jangan ubah kolom `category` yang sudah ada, supaya data lama tetap aman. `category` tetap untuk topik teknis, `package` untuk jenis kebutuhan.

### 1.5 Selesai bila

- [ ] Enum punya unit test label dan value.
- [ ] Migrasi jalan dan rollback bersih.
- [ ] Factory `OrderFactory` dan `OrderAttachmentFactory` ada.
- [ ] Tidak ada string label paket yang di-hardcode di lebih dari satu tempat.

---

## 2. Halaman publik `/layanan`

### 2.1 Route dan controller

- `GET /layanan` → `PublicSiteController::services()`, name `public.services.index`.
- Ambil data paket dari enum + sumber harga (bagian 2.3).
- Kirim juga `siteSettings` seperti halaman publik lain.

### 2.2 Tampilan `resources/views/public/services/index.blade.php`

Urutan section sesuai dokumen:

1. Hero: label kecil, H1, intro, catatan harga.
2. Grid 4 kartu paket + kartu Custom. Tiap kartu: satu kalimat, cocok untuk, daftar dapat, daftar tidak termasuk, dasar harga, estimasi, tombol.
3. Tabel ringkas 4 paket.
4. Alur kerja 3 langkah (kirim kebutuhan → diskusi lingkup → penawaran dan mulai).
5. FAQ 6 item, pakai `<details>` atau accordion yang sudah ada polanya.
6. CTA penutup ke form pesanan.

Aturan yang wajib dipatuhi:

- Harga sebagai teks, bukan gambar.
- Tombol memakai kata kerja: Ajukan, Mulai, Jadwalkan, Minta, Ceritakan.
- Jangan menulis "joki tugas".
- Alt gambar pola `Ilustrasi paket [nama paket] Loftide`.
- Semua label dan pesan error Bahasa Indonesia, istilah teknis tetap Inggris.

### 2.3 Sumber harga

Rekomendasi: simpan 4 harga di `site_settings` (mis. JSON `package_prices` atau 4 kolom), edit di tab Landing pada halaman Settings. Alasannya, pemilik sudah biasa mengubah copy di sana dan harga akan sering berubah. Copy kartu tetap di Blade.

Alternatif lebih cepat: `config/packages.php`. Pilih ini hanya kalau harga dianggap jarang berubah, karena setiap perubahan butuh deploy.

### 2.4 Navigasi

- Menu desktop, mobile, dan footer: "Layanan" diarahkan ke `route('public.services.index')`, bukan lagi `home#capabilities`.
- Section `#capabilities` di home tetap ada, tambahkan tautan "Lihat paket dan harga".
- CTA utama di header: pertimbangkan "Lihat Paket" atau tetap "Mulai Proyek" yang menuju `/pesanan`.
- Pastikan status aktif menu benar saat berada di `/layanan`.

### 2.5 SEO

- Title: `Paket & Harga Layanan | Loftide Software Studio`.
- Description dan keywords dari dokumen.
- Struktur heading: satu H1, H2 per paket, H2 FAQ, H3 per pertanyaan.
- `og:title`, `og:description`, canonical `/layanan`.

### 2.6 Selesai bila

- [ ] `/layanan` tampil benar di mobile dan desktop.
- [ ] Semua tombol membawa paket yang benar ke form (`/pesanan?paket=desain-brand`).
- [ ] Tidak ada harga yang tertulis di dalam gambar.
- [ ] Test: halaman 200, memuat 4 nama paket, dan tidak memuat kata "joki".

---

## 3. Form pesanan `/pesanan`

### 3.1 Route

- `GET /pesanan` → form, name `public.orders.create`.
- `POST /pesanan` → simpan, throttle 5 per menit, name `public.orders.store`.
- `GET /pesanan/{order:public_token}` → halaman status untuk pengirim, name `public.orders.show`.

### 3.2 Field sesuai dokumen

1. Nama (wajib)
2. Email (wajib)
3. Nomor WhatsApp (opsional)
4. Jenis kebutuhan (wajib, dropdown dari enum, terisi otomatis dari `?paket=`)
5. Yang ingin dicapai (wajib, textarea)
6. Perkiraan anggaran (wajib, dropdown rentang)
7. Target selesai (opsional, date, minimal hari ini)
8. Lampiran (opsional, maksimal 2, PDF/gambar, maksimal 5 MB per file)
9. Persetujuan data (wajib, checkbox)

Tambahan teknis:

- Honeypot `website` seperti form inquiry yang sudah ada.
- Simpan UTM dari query string kalau ada.
- `old()` dan pesan error per field dalam Bahasa Indonesia.
- Setelah sukses, redirect ke halaman status dengan kode referensi, bukan ke home.

### 3.3 Validasi

Buat `app/Http/Requests/Orders/StoreOrderRequest.php`:

- `package` → `Rule::enum(ServicePackage::class)`, tolak `belum-yakin` hanya kalau memang tidak boleh, atau izinkan dengan penanganan khusus.
- `budget_range` → `Rule::in` dari daftar resmi.
- `attachments.*` → `mimes:pdf,jpg,jpeg,png,webp`, `max:5120`.
- `attachments` → `max:2`.
- `consent` → `accepted`.
- Email di-lowercase dan di-trim.
- Nomor WhatsApp dinormalisasi ke format `62...` untuk link `wa.me`.

### 3.4 Penyimpanan lampiran

- Simpan ke `storage/app/private/orders/{order_id}/`.
- Nama file diacak, nama asli disimpan di database.
- Kalau penyimpanan gagal di tengah jalan, hapus file yang sudah terlanjur tersimpan.
- Route unduh: `GET /dashboard/orders/{order}/attachments/{attachment}` dengan otorisasi admin/CS.

### 3.5 Halaman status pesanan

Tampilkan kode referensi, ringkasan paket, status, dan kontak. Token acak 64 karakter seperti tiket support. Jangan tampilkan data internal atau catatan staf.

### 3.6 Selesai bila

- [ ] Form bisa dikirim dengan dan tanpa lampiran.
- [ ] Semua aturan validasi punya test, termasuk file lebih dari 2 dan format salah.
- [ ] Halaman status tidak bisa dibuka dengan token salah (404).
- [ ] Tidak ada lampiran yang bisa diakses tanpa login.

---

## 4. Dashboard pesanan

### 4.1 Route dan controller

`app/Http/Controllers/OrderController.php`:

- `index` — daftar dengan filter paket, status, dan rentang tanggal; pencarian nama/email/kode.
- `show` — detail pesanan, lampiran, catatan internal.
- `updateStatus` — ubah status pipeline.
- `updateNote` — simpan catatan internal.
- `exportCsv` — ekspor laporan pesanan.

### 4.2 Tampilan

- Menu sidebar baru "Pesanan" dengan badge jumlah pesanan berstatus `baru`.
- Kartu KPI: pesanan baru, total per paket, jumlah deal, dan konversi kasar.
- Tabel: kode, nama, paket, anggaran, target, status, tanggal masuk.
- Detail: data klien, tujuan, anggaran, lampiran, catatan, tombol ubah status, tombol "Buat tiket support".
- Warna badge status mengikuti pola `TicketStatus`.

### 4.3 Alur kerja staf

1. Pesanan masuk → status `baru`.
2. CS membuka detail → status `dihubungi`.
3. Penawaran dikirim → status `penawaran_dikirim`.
4. Klien setuju → `deal`; kalau tidak → `batal`.

### 4.4 Selesai bila

- [ ] Filter dan pencarian tidak saling menghapus.
- [ ] Ekspor CSV berisi satu baris per pesanan dan aman dari formula injection (prefix `'` untuk sel yang diawali `=`, `+`, `-`, `@`).
- [ ] Badge sidebar ikut berubah saat status diubah.

---

## 5. Integrasi tiket support

### 5.1 Form tiket publik

- Tambah dropdown "Jenis kebutuhan" di atas "Topik".
- Sumber pilihan: `ServicePackage`, default `belum-yakin`.
- Update `CreateSupportTicketRequest`: ganti daftar kategori hardcoded dengan `Rule::in` dari enum kategori, dan validasi `package` dengan `Rule::enum`.
- Hapus duplikasi daftar kategori di Blade; ambil dari satu sumber (enum atau config).

### 5.2 Dashboard support

- Tampilkan badge paket di list dan detail tiket.
- Tambah filter paket.
- Masukkan kolom paket di laporan KPI dan ekspor CSV.

### 5.3 Hubungan pesanan dan tiket

- Tambah `order_id` nullable di `support_tickets` (opsional, tapi disarankan).
- Tombol "Buat tiket support" dari detail pesanan mengisi nama, email, telepon, paket, dan subjek otomatis.
- Tiket hasil konversi ditautkan balik ke pesanan.

### 5.4 Selesai bila

- [ ] Tiket lama tetap tampil normal tanpa paket.
- [ ] Tiket baru menyimpan paket yang dipilih.
- [ ] Laporan per paket tidak error saat ada tiket tanpa paket.

---

## 6. Notifikasi, anti-spam, dan verifikasi email

### 6.1 Notifikasi

- Email ke tim saat pesanan baru masuk, berisi kode, paket, ringkasan, dan tautan dashboard.
- Email konfirmasi ke pengirim berisi kode referensi dan estimasi respons.
- Gunakan queue supaya submit tidak menunggu SMTP.
- Kalau SMTP belum siap, minimal simpan ke database dan tampilkan di dashboard. Jangan biarkan form terlihat sukses padahal email gagal tanpa catatan.

### 6.2 Verifikasi email (opsional, keputusan pemilik)

Kalau dipakai:

- Status awal `menunggu_verifikasi`.
- Kirim tautan bertanda tangan (signed URL) berlaku 24 jam.
- Setelah diklik, status menjadi `baru`.
- Pesanan yang belum verifikasi tetap terlihat di dashboard dengan penanda.

Kalau tidak dipakai, cukup validasi format email dan konfirmasi manual oleh CS. Ini lebih sederhana dan tidak menahan pesanan.

### 6.3 Anti-spam

- Honeypot (sudah ada polanya).
- Throttle 5 per menit per IP.
- Opsional: captcha kalau mulai ada spam.
- Log alasan penolakan tanpa menyimpan isi pesan spam.

---

## 7. QA dan rilis

### 7.1 Test wajib

- `PublicSiteTest`: `/layanan` 200 dan memuat 4 paket.
- `OrderTest`: validasi wajib, enum paket, anggaran, tanggal, lampiran, consent, penyimpanan, token status.
- `OrderManagementTest`: admin bisa lihat, filter, ubah status, ekspor; non-admin ditolak.
- `SupportChatAndKpiTest`: tiket menyimpan paket dan laporan tidak rusak.
- Test lama yang mengecek kategori tiket perlu disesuaikan.

### 7.2 Pemeriksaan manual

- Mobile 360 px, tablet, desktop.
- Keyboard-only: semua field dan tombol bisa dijangkau, fokus terlihat.
- Kontras teks harga dan badge.
- Form dengan error: data tidak hilang.
- Upload file besar dan format salah.
- Buka `/layanan?paket=...` dan `/pesanan?paket=...` dengan nilai tidak dikenal.

### 7.3 Perintah rilis

```bash
php artisan test
php -l app/Enums/ServicePackage.php
npm run build
php artisan migrate --force
php artisan storage:link
```

Catatan: `public/storage` belum ada di repo ini, jadi `storage:link` wajib di server kalau lampiran memakai disk publik. Untuk rekomendasi disk privat, `storage:link` tidak dibutuhkan.

### 7.4 Sebelum PR

- [ ] `php artisan test` hijau.
- [ ] `npm run build` sukses.
- [ ] Tidak ada data sensitif di commit.
- [ ] Branch dari `development`, PR ke `development`.
- [ ] Deskripsi PR memuat daftar migrasi dan langkah deploy.

---

## 8. Pembagian tugas yang disarankan

| Bagian | Penanggung jawab | Catatan |
|---|---|---|
| Enum, migrasi, model, request | Backend developer | Fase 1, 3.3, 5.1 |
| Halaman `/layanan` | Frontend developer | Fase 2, butuh copy final dari Documenter |
| Form `/pesanan` | Frontend + backend | UI dan validasi harus satu paket kerja |
| Dashboard pesanan | Backend developer | Fase 4 |
| Integrasi tiket | Backend developer | Fase 5 |
| Notifikasi email | Backend developer | Fase 6, butuh konfigurasi SMTP |
| QA dan PR | Frontend + backend | Fase 7 |
| Cek copy dan konsistensi istilah | Documenter | Sebelum PR |

---

## 9. Estimasi kasar

Angka ini untuk satu developer, bukan komitmen.

| Fase | Ukuran | Perkiraan |
|---|---|---|
| 1. Fondasi data | M | 1–1,5 hari |
| 2. Halaman `/layanan` | M | 2–3 hari |
| 3. Form pesanan | M | 2–3 hari |
| 4. Dashboard pesanan | M | 2–3 hari |
| 5. Integrasi tiket | S | 1 hari |
| 6. Notifikasi dan verifikasi | S–M | 1–2 hari |
| 7. QA dan rilis | S | 1–2 hari |
| **Total** | | **10–15 hari kerja** |

Dengan dua developer yang bekerja paralel (frontend halaman dan form, backend data dan dashboard), target realistis sekitar satu minggu kerja, dengan catatan harga dan keputusan pemilik sudah tersedia di awal.

---

## 10. Risiko dan jebakan

1. **Label paket tersebar.** Kalau label ditulis ulang di Blade, request, dan laporan, cepat atau lambat akan beda. Pakai enum sejak awal.
2. **Harga di gambar.** Tidak terbaca mesin pencari dan pembaca layar. Selalu teks.
3. **Lampiran publik.** Brief klien bisa berisi data internal. Simpan privat dan sajikan lewat route ber-otorisasi.
4. **Email gagal tapi form terlihat sukses.** Bungkus pengiriman email dengan try/catch dan catat kegagalan.
5. **Data tiket lama.** Jangan mengubah nilai `category` lama; tambah kolom baru agar laporan historis tetap valid.
6. **Scope creep.** Fitur di luar dokumen (payment gateway, kalkulator harga, chat otomatis) jangan dimasukkan ke fase ini.
7. **Form pesanan dan form pertanyaan tercampur.** Pertahankan dua jalur: `/pesanan` untuk pesanan, `/inquiries` untuk pertanyaan. Ini juga menjaga laporan tetap bersih.

---

## 11. Urutan commit yang disarankan

1. `feat: tambah enum paket layanan dan status pesanan`
2. `feat: tambah tabel pesanan, lampiran, dan kolom paket tiket`
3. `feat: halaman paket layanan dan navigasi`
4. `feat: form pesanan dan halaman status`
5. `feat: dashboard pesanan dan ekspor`
6. `feat: integrasi paket ke tiket support`
7. `feat: notifikasi pesanan dan anti-spam`
8. `test: cakupan pesanan, paket, dan tiket`
9. `docs: perbarui catatan deploy`

Satu commit satu fase memudahkan review dan rollback.
