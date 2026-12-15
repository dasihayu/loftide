<x-layouts.app :title="'Masuk - ' . config('app.name', 'Laravel')">
    <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12">
        <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-8 shadow-sm">
            <div class="mb-6">
                <div class="mb-4 inline-flex h-11 w-11 items-center justify-center overflow-hidden rounded-xl bg-surface">
                    <img
                        src="{{ $siteSettings->logoUrl() }}"
                        alt="{{ $siteSettings->site_name }} logo"
                        width="44"
                        height="44"
                        decoding="async"
                        class="h-full w-full scale-125 object-contain"
                    >
                </div>

                <h1 class="text-xl font-semibold tracking-tight text-ink">
                    Masuk
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Masuk dengan akun Anda untuk melanjutkan.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-primary-200 bg-success-soft px-4 py-3 text-sm text-primary-800">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-ink">
                        Email
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink shadow-xs outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    @error('email')
                        <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-ink">
                        Password
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        class="mt-1.5 block w-full rounded-lg border border-line bg-surface px-3.5 py-2 text-sm text-ink shadow-xs outline-none transition placeholder:text-ink-muted/60 focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                    @error('password')
                        <p class="mt-1.5 text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center">
                    <input
                        id="remember"
                        name="remember"
                        type="checkbox"
                        value="1"
                        @checked(old('remember'))
                        class="h-4 w-4 rounded border-line-strong accent-primary focus:ring-primary/20"
                    >
                    <label for="remember" class="ml-2 block text-sm text-ink-muted">
                        Remember me
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full cursor-pointer rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-primary-foreground shadow-xs transition hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary/30"
                >
                    Masuk
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
