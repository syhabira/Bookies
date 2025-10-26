<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Bookie') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
      <script src="https://kit.fontawesome.com/02b1edd5b5.js" crossorigin="anonymous"></script>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin();
        $navItems = $isAdmin
            ? [
                [
                    'label' => 'Dasbor',
                    'route' => route('admin.dashboard'),
                    'active' => request()->routeIs('admin.dashboard'),
                    'icon' => 'space_dashboard',
                ],
                [
                    'label' => 'Kelola Buku',
                    'route' => route('admin.books.index'),
                    'active' => request()->routeIs('admin.books.*'),
                    'icon' => 'menu_book',
                ],
                [
                    'label' => 'Peminjaman',
                    'route' => route('admin.borrowings.index'),
                    'active' => request()->routeIs('admin.borrowings.*'),
                    'icon' => 'swap_calls',
                ],
            ]
            : [
                [
                    'label' => 'Katalog Buku',
                    'route' => route('student.books.index'),
                    'active' => request()->routeIs('student.books.*'),
                    'icon' => 'collections_bookmark',
                ],
                [
                    'label' => 'Riwayat Peminjaman',
                    'route' => route('student.borrowings.index'),
                    'active' => request()->routeIs('student.borrowings.*'),
                    'icon' => 'history',
                ],
                [
                    'label' => 'Profil',
                    'route' => route('profile.edit'),
                    'active' => request()->routeIs('profile.*'),
                    'icon' => 'manage_accounts',
                ],
            ];

        $pageHeading = $pageHeading ?? ($header ?? null);
        $pageDescription = $pageDescription ?? ($isAdmin
                ? 'Kelola koleksi dan peminjaman perpustakaan.'
                : 'Temukan buku favoritmu dan ajukan peminjaman.');
        $roleLabel = $user?->role
            ? \Illuminate\Support\Str::of($user->role)->replace('_', ' ')->title()
            : null;
    @endphp

    <div x-data="{ mobileNav: false }" class="relative flex min-h-screen flex-col">
        <div class="absolute inset-x-0 top-0 -z-10 h-64 bg-gradient-to-b from-mint-100/60 via-eggshell to-eggshell"></div>

        <header class="sticky top-0 z-40 border-b border-sand/70 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-6 px-6 py-4">
                <div class="flex flex-1 items-center gap-6">
                    <a href="/"
                        class="flex items-center gap-3">
                        <span
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-rose-500 text-lg font-semibold text-white">
                          <i class="fa-solid fa-book"></i>
                        </span>
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-dusk/60">{{ config('app.name') }}</p>
                            <p class="font-display text-md text-forest">Library Suite</p>
                        </div>
                    </a>

                    <nav class="hidden flex-1 items-center gap-2 md:flex">
                        @foreach ($navItems as $item)
                            <a href="{{ $item['route'] }}"
                                class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold transition @if ($item['active']) bg-forest text-white shadow-lg shadow-forest/15 @else text-dusk/70 hover:bg-mint-100 hover:text-forest @endif">
                                <span class="material-symbols-rounded text-base">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                </div>

                <div class="hidden items-center gap-6 md:flex">
                    <div class="text-right">
                        <p class="text-sm font-semibold text-forest">{{ $user?->name }}</p>
                        <p class="text-xs uppercase tracking-[0.25em] text-dusk/50">{{ $roleLabel }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-sand bg-white px-4 py-2 text-xs font-semibold text-forest transition hover:border-mint-300 hover:bg-mint-100/70">
                        <span class="material-symbols-rounded text-base">account_circle</span>
                        Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-full bg-dusk px-4 py-2 text-xs font-semibold text-eggshell transition hover:bg-forest">
                            <span class="material-symbols-rounded text-base">logout</span>
                            Keluar
                        </button>
                    </form>
                </div>

            </div>

            <div class="border-t border-sand/50 px-6 py-3 md:hidden">
                <div class="mx-auto flex max-w-7xl items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-forest">{{ $user?->name }}</p>
                        <p class="text-xs uppercase tracking-[0.25em] text-dusk/50">{{ $roleLabel }}</p>
                    </div>
                    <button type="button" class="inline-flex items-center gap-2 rounded-full border border-sand px-3 py-2 text-xs font-semibold text-dusk transition hover:bg-mint-100 hover:text-forest"
                        @click="mobileNav = !mobileNav" :aria-expanded="mobileNav.toString()">
                        <span class="material-symbols-rounded text-base" x-show="!mobileNav">menu</span>
                        <span class="material-symbols-rounded text-base" x-show="mobileNav" x-cloak>close</span>
                        Menu
                    </button>
                </div>

                <div x-show="mobileNav" x-cloak x-transition
                    class="mt-4 space-y-3 rounded-3xl border border-sand bg-white/90 p-4 text-sm font-medium text-dusk/80 shadow-lg shadow-forest/10">
                    <nav class="space-y-2">
                        @foreach ($navItems as $item)
                            <a href="{{ $item['route'] }}"
                                class="flex items-center justify-between rounded-2xl px-4 py-2 transition @if ($item['active']) bg-mint-100/90 text-forest @else hover:bg-mint-50 @endif">
                                <span class="inline-flex items-center gap-2">
                                    <span class="material-symbols-rounded text-base">{{ $item['icon'] }}</span>
                                    {{ $item['label'] }}
                                </span>
                                @if ($item['active'])
                                    <span class="material-symbols-rounded text-sm text-forest">radio_button_checked</span>
                                @endif
                            </a>
                        @endforeach
                    </nav>

                    <div class="grid gap-3 border-t border-sand/50 pt-3 text-xs">
                        <a href="{{ route('profile.edit') }}"
                            class="inline-flex items-center justify-center gap-2 rounded-2xl border border-sand px-3 py-2 font-semibold text-forest transition hover:bg-mint-100">
                            <span class="material-symbols-rounded text-base">account_circle</span>
                            Kelola Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-dusk px-3 py-2 font-semibold text-eggshell transition hover:bg-forest">
                                <span class="material-symbols-rounded text-base">logout</span>
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 pb-12">
            <section class="border-b border-sand/60">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-6 pb-5 pt-10 md:flex-row md:items-end md:justify-between">
                    <div class="space-y-2">
                        @if ($pageHeading)
                            <h1 class="text-3xl font-semibold leading-tight text-forest">
                                {!! $pageHeading !!}
                            </h1>
                        @endif
                        @if ($pageDescription)
                            <p class="muted max-w-2xl">
                                {{ $pageDescription }}
                            </p>
                        @endif
                    </div>
                </div>
            </section>

            <div class="mx-auto max-w-7xl space-y-6 px-6 pt-8">
                @if (session('status'))
                    <div
                        class="rounded-3xl border border-mint-300 bg-mint-50 px-4 py-3 text-sm font-medium text-forest shadow shadow-forest/5">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-sand/70 bg-white/80 py-6">
            <div class="mx-auto flex max-w-7xl flex-col gap-3 px-6 text-xs text-dusk/60 md:flex-row md:items-center md:justify-between">
                <p>&copy; {{ now()->year }} {{ config('app.name') }} Library Platform. All rights reserved.</p>
                <p class="uppercase tracking-[0.35em] text-dusk/40">Modern tools for connected libraries.</p>
            </div>
        </footer>
    </div>
</body>

</html>
