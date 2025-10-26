<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk | '.config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:wght@300;400;600&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="relative min-h-screen overflow-hidden bg-eggshell">
    <div class="pointer-events-none absolute inset-0">
        <div class="absolute inset-x-0 top-0 h-64 bg-gradient-to-b from-mint-100/80 via-eggshell to-transparent"></div>
        <div class="absolute -top-32 -right-20 h-72 w-72 rounded-full bg-mint-100 blur-3xl"></div>
        <div class="absolute -bottom-20 -left-10 h-80 w-80 rounded-full bg-sand/70 blur-3xl"></div>
    </div>

    <div class="relative z-10 flex min-h-screen items-center">
        <div class="mx-auto grid w-full max-w-7xl gap-16 px-6 py-16 lg:grid-cols-[1.1fr_1fr]">
            <div class="flex flex-col gap-10">
                <div class="inline-flex w-fit items-center gap-3 rounded-full border border-forest/10 bg-white/70 px-5 py-2 text-xs font-semibold uppercase tracking-[0.3em] text-dusk/60 shadow-sm shadow-forest/5">
                    <span class="material-symbols-rounded text-sm text-forest">auto_stories</span>
                    {{ config('app.name') }}
                </div>
                <div class="space-y-6">
                    <h1 class="font-display text-4xl leading-snug text-forest md:text-5xl">
                        Ruang kendali koleksi buku yang terasa seperti aplikasi modern.
                    </h1>
                    <p class="text-base leading-relaxed text-dusk/75">
                        {{ config('app.name') }} membantu tim perpustakaan dan siswa berkolaborasi. Admin dapat memantau inventaris dan alur peminjaman, sementara siswa menemukan buku terbaru melalui pengalaman layaknya butik literasi.
                    </p>
                </div>
                <dl class="grid gap-6 text-sm text-dusk/70 sm:grid-cols-3">
                    <div class="rounded-3xl border border-sand bg-white/80 p-5 shadow shadow-forest/5">
                        <dt class="text-xs uppercase tracking-[0.35em] text-dusk/45">Akses</dt>
                        <dd class="mt-3 text-lg font-semibold text-forest">Masuk dengan username</dd>
                    </div>
                    <div class="rounded-3xl border border-sand bg-white/80 p-5 shadow shadow-forest/5">
                        <dt class="text-xs uppercase tracking-[0.35em] text-dusk/45">Kontrol</dt>
                        <dd class="mt-3 text-lg font-semibold text-forest">Kelola stok & katalog</dd>
                    </div>
                    <div class="rounded-3xl border border-sand bg-white/80 p-5 shadow shadow-forest/5">
                        <dt class="text-xs uppercase tracking-[0.35em] text-dusk/45">Kolaborasi</dt>
                        <dd class="mt-3 text-lg font-semibold text-forest">Peminjaman transparan</dd>
                    </div>
                </dl>
            </div>

            <div class="form-shell relative overflow-hidden">
                <div class="absolute -top-28 -right-16 h-40 w-40 rounded-full bg-mint-100 blur-3xl"></div>
                <div class="relative space-y-6">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-mint-100 text-forest">
                            <span class="material-symbols-rounded text-2xl">account_circle</span>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.35em] text-dusk/45">Masuk</p>
                        <h2 class="text-xl font-semibold text-forest">Siap mengelola perpustakaan?</h2>
                        </div>
                    </div>

                    <p class="muted">
                        Gunakan kredensial admin atau siswa. Sistem akan menyesuaikan dashboard secara otomatis.
                    </p>

                    <div class="space-y-6">
                        {{ $slot }}
                    </div>
                </div>

                <p class="mt-10 text-center text-xs text-dusk/50">
                    &copy; {{ now()->year }} {{ config('app.name') }} Library Platform.
                </p>
            </div>
        </div>
    </div>
</body>

</html>
