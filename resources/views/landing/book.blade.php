<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $book->title }} | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;600&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-eggshell text-dusk">
    <div class="pointer-events-none fixed inset-x-0 top-0 z-[-1] h-[420px] bg-gradient-to-b from-mint-100/70 via-eggshell to-transparent"></div>

    <header class="sticky top-0 z-40 border-b border-sand/70 bg-white/90 backdrop-blur">
        <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-6 px-6 py-5">
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-mint-100 text-lg font-semibold text-forest">{{ strtoupper(mb_substr(config('app.name'), 0, 1)) }}</span>
                <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-dusk/50">{{ config('app.name') }}</p>
                    <p class="font-display text-xl text-forest">Library Studio</p>
                </div>
            </a>

            <nav class="hidden items-center gap-1 text-sm font-semibold text-dusk/60 md:flex">
                <a href="{{ route('landing') }}#katalog" class="rounded-full px-4 py-2 transition hover:bg-mint-100 hover:text-forest">Katalog</a>
                <a href="{{ route('landing') }}#fitur" class="rounded-full px-4 py-2 transition hover:bg-mint-100 hover:text-forest">Keunggulan</a>
                <a href="{{ route('landing') }}#teknologi" class="rounded-full px-4 py-2 transition hover:bg-mint-100 hover:text-forest">Teknologi</a>
            </nav>

            <div class="flex items-center gap-3 text-sm font-semibold text-forest">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.books.index') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-2 transition hover:bg-eggshell">
                        <span class="material-symbols-rounded text-base">space_dashboard</span>
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-2 transition hover:bg-eggshell">
                        <span class="material-symbols-rounded text-base">login</span>
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                        class="inline-flex items-center gap-2 rounded-full bg-forest px-4 py-2 text-eggshell transition hover:bg-dusk">
                        <span class="material-symbols-rounded text-base">person_add</span>
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-6 pb-16 pt-16 md:pt-20">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.1fr]">
            <div class="space-y-6 rounded-brand border border-sand bg-white/95 p-6 shadow-panel">
                <div class="relative overflow-hidden rounded-brand border border-sand bg-eggshell">
                    @if ($book->cover_image_path)
                        <img src="{{ asset('storage/' . $book->cover_image_path) }}" alt="Sampul {{ $book->title }}"
                            class="w-full object-cover" />
                    @else
                        <div class="flex h-[480px] w-full items-center justify-center text-sm font-semibold text-dusk/40">
                            Belum ada cover
                        </div>
                    @endif
                    <div class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-forest">
                        <span class="material-symbols-rounded text-sm">category</span>
                        {{ $book->category }}
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 text-xs font-semibold">
                    <span class="inline-flex items-center gap-2 rounded-full border border-mint-300 bg-mint-100 px-3 py-1 text-forest">
                        <span class="material-symbols-rounded text-base">inventory_2</span>
                        Stok: {{ $book->quantity }}
                    </span>
                    <span class="inline-flex items-center gap-2 rounded-full border border-sand px-3 py-1 text-dusk/60">
                        <span class="material-symbols-rounded text-base">schedule</span>
                        {{ optional($book->updated_at)->translatedFormat('d M Y') }}
                    </span>
                </div>
            </div>

            <article class="space-y-6 rounded-brand border border-sand bg-white/95 p-8 shadow-panel">
                <header class="space-y-2">
                    <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Detail Buku</p>
                    <h1 class="font-display text-3xl text-forest">{{ $book->title }}</h1>
                    <p class="text-xs uppercase tracking-[0.3em] text-dusk/50">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                </header>

                <div class="rounded-3xl border border-sand bg-eggshell px-6 py-5 text-sm leading-relaxed text-dusk/70 shadow-inner shadow-forest/5">
                    {{ $book->description }}
                </div>

                <div class="rounded-3xl border border-mint-300 bg-white px-6 py-6 shadow-panel shadow-forest/10">
                    <h2 class="font-display text-xl text-forest">Tertarik meminjam buku ini?</h2>
                    <p class="mt-2 text-xs text-dusk/60">
                        {{ $book->quantity > 0 ? 'Login dengan akun siswa, lalu isi formulir peminjaman pada halaman berikutnya.' : 'Stok sedang kosong. Hubungi admin perpustakaan atau cek kembali nanti.' }}
                    </p>
                    <div class="mt-4 flex flex-wrap gap-3 text-sm font-semibold">
                        @auth
                            @if (auth()->user()->isStudent())
                                <a href="{{ route('student.books.show', $book) }}"
                                    class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-eggshell transition hover:bg-dusk">
                                    <span class="material-symbols-rounded text-base">library_books</span>
                                    Ajukan Peminjaman
                                </a>
                            @elseif(auth()->user()->isAdmin())
                                <a href="{{ route('admin.books.edit', $book) }}"
                                    class="inline-flex items-center gap-2 rounded-full bg-sand px-5 py-2.5 text-forest transition hover:bg-eggshell">
                                    <span class="material-symbols-rounded text-base">edit</span>
                                    Kelola Buku
                                </a>
                            @endif
                        @else
                            <a href="{{ route('student.books.show', $book) }}"
                                class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-eggshell transition hover:bg-dusk">
                                <span class="material-symbols-rounded text-base">login</span>
                                Masuk untuk Meminjam
                            </a>
                            <a href="{{ route('register') }}"
                                class="inline-flex items-center gap-2 rounded-full border border-sand px-5 py-2.5 text-forest transition hover:bg-eggshell">
                                <span class="material-symbols-rounded text-base">person_add</span>
                                Daftar Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <dl class="grid gap-4 text-xs text-dusk/60 sm:grid-cols-2">
                    <div class="rounded-2xl border border-sand bg-eggshell px-4 py-3">
                        <dt class="font-semibold text-forest">Terakhir diperbarui</dt>
                        <dd class="mt-1">{{ optional($book->updated_at)->translatedFormat('d M Y H:i') }}</dd>
                    </div>
                    <div class="rounded-2xl border border-sand bg-eggshell px-4 py-3">
                        <dt class="font-semibold text-forest">Ditambahkan pada</dt>
                        <dd class="mt-1">{{ optional($book->created_at)->translatedFormat('d M Y H:i') }}</dd>
                    </div>
                </dl>

                <a href="{{ route('landing') }}"
                    class="inline-flex items-center gap-2 text-xs font-semibold text-forest transition hover:text-dusk">
                    <span class="material-symbols-rounded text-base">arrow_back</span>
                    Kembali ke katalog
                </a>
            </article>
        </div>
    </main>

    <footer class="border-t border-sand/70 bg-white/90">
        <div class="mx-auto flex w-full max-w-7xl flex-col items-center justify-between gap-3 px-6 py-6 text-xs text-dusk/60 md:flex-row">
            <p>&copy; {{ now()->year }} {{ config('app.name') }} Library Platform.</p>
            <p class="uppercase tracking-[0.35em] text-dusk/40">Modern tools for connected libraries.</p>
        </div>
    </footer>
</body>

</html>
