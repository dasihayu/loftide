<x-layouts.app :title="'Dashboard - ' . config('app.name', 'Laravel')">
    <div class="min-h-screen">
        <header class="border-b border-line bg-surface">
            <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 text-base font-semibold tracking-tight text-ink">
                    <span class="inline-block h-2.5 w-2.5 rounded-full bg-primary"></span>
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>

                <div class="flex items-center gap-4">
                    <span class="text-sm text-ink-muted">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="cursor-pointer rounded-lg border border-line bg-surface px-3.5 py-1.5 text-sm font-medium text-ink transition hover:border-primary-300 hover:bg-primary-soft hover:text-primary-800"
                        >
                            Log out
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-5xl px-6 py-10">
            <div class="rounded-2xl border border-line bg-surface p-6 shadow-xs">
                <div class="inline-flex items-center rounded-full bg-primary-soft px-2.5 py-0.5 text-xs font-medium text-primary-700">
                    Active Session
                </div>

                <h1 class="mt-3 text-lg font-semibold text-ink">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    You are logged in as <span class="font-medium text-ink">{{ auth()->user()->email }}</span>.
                </p>
            </div>
        </main>
    </div>
</x-layouts.app>
