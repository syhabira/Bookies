<x-app-layout>
    <x-slot name="pageHeading">
        Panel Admin
    </x-slot>

    <x-slot name="pageDescription">
        Ringkasan statistik koleksi buku dan aktivitas peminjaman terbaru.
    </x-slot>

    @php
        $statCards = [
            [
                'label' => 'Total Buku',
                'value' => $totalBooks,
                'description' => 'Jumlah seluruh koleksi di perpustakaan.',
                'icon' => 'library_books',
                'accent' => 'bg-mint-100 text-forest',
            ],
            [
                'label' => 'Buku Tersedia',
                'value' => $availableBooks,
                'description' => 'Siap dipinjam kapan saja.',
                'icon' => 'inventory_2',
                'accent' => 'bg-forest/10 text-forest',
            ],
            [
                'label' => 'Dalam Proses',
                'value' => $processingBorrowings,
                'description' => 'Menunggu konfirmasi admin.',
                'icon' => 'watch_later',
                'accent' => 'bg-sand/70 text-dusk',
            ],
            [
                'label' => 'Sedang Dipinjam',
                'value' => $activeBorrowings,
                'description' => 'Buku berada pada siswa.',
                'icon' => 'person_book',
                'accent' => 'bg-rose-100 text-rose-600',
            ],
        ];
    @endphp

    <section class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($statCards as $card)
            <article class="rounded-brand border border-sand bg-white/95 p-6 shadow-panel shadow-forest/5 transition hover:-translate-y-1">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-full {{ $card['accent'] }}">
                    <span class="material-symbols-rounded text-xl">{{ $card['icon'] }}</span>
                </span>
                <p class="mt-6 text-xs uppercase tracking-[0.35em] text-dusk/45">{{ $card['label'] }}</p>
                <p class="mt-3 text-3xl font-semibold text-forest">{{ $card['value'] }}</p>
                <p class="mt-2 text-sm leading-relaxed text-dusk/70">{{ $card['description'] }}</p>
            </article>
        @endforeach
    </section>

    <section class="rounded-brand border border-sand bg-white/95 p-6 shadow-panel">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[0.4em] text-dusk/45">Aktivitas</p>
                <h3 class="font-display text-2xl text-forest">Peminjaman Terbaru</h3>
                <p class="muted">Lima pengajuan dan peminjaman terakhir yang masuk ke sistem.</p>
            </div>
            <a href="{{ route('admin.borrowings.index') }}"
                class="inline-flex items-center gap-2 text-xs font-semibold text-forest transition hover:text-mint-700">
                Lihat semua
                <span class="material-symbols-rounded text-sm">north_east</span>
            </a>
        </div>

        <div class="mt-6 space-y-4">
            @forelse ($recentBorrowings as $borrowing)
                <div class="rounded-3xl border border-sand bg-eggshell/80 p-4 shadow-inner shadow-forest/5 transition hover:border-mint-300">
                    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-forest">{{ $borrowing->book->title }}</p>
                            <p class="text-xs text-dusk/60">Dipinjam oleh <span class="font-medium text-forest">{{ $borrowing->borrower_name }}</span></p>
                        </div>
                        <span class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-1 text-xs font-semibold capitalize text-dusk/70">
                            <span class="material-symbols-rounded text-sm text-mint-600">lens_blur</span>
                            {{ $borrowing->statusLabel() }}
                        </span>
                    </div>
                    <dl class="mt-4 grid gap-3 text-xs text-dusk/60 md:grid-cols-4">
                        <div class="inline-flex items-center gap-2">
                            <span class="material-symbols-rounded text-base text-forest/80">calendar_today</span>
                            {{ $borrowing->borrowed_at->translatedFormat('d M Y') }}
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <span class="material-symbols-rounded text-base text-rose-400">event</span>
                            {{ $borrowing->return_date->translatedFormat('d M Y') }}
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <span class="material-symbols-rounded text-base text-mint-600">library_books</span>
                            {{ $borrowing->quantity }} exemplar
                        </div>
                        <div class="inline-flex items-center gap-2">
                            <span class="material-symbols-rounded text-base text-dusk/50">person</span>
                            {{ $borrowing->user->username }}
                        </div>
                    </dl>
                </div>
            @empty
                <div class="rounded-3xl border border-dashed border-sand bg-white/80 p-6 text-center text-sm text-dusk/60">
                    Belum ada aktivitas peminjaman baru.
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>
