<x-app-layout>
    <x-slot name="pageHeading">
        Riwayat Peminjaman Saya
    </x-slot>

    <x-slot name="pageDescription">
        Lacak status peminjaman dan jadwal pengembalian bukumu di sini.
    </x-slot>

    <div class="overflow-hidden rounded-brand border border-sand bg-white/95 shadow-panel">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-sand text-sm">
                <thead class="bg-eggshell/60">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Judul Buku</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Tanggal Pinjam</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Tanggal Kembali</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sand/60 bg-white/70">
                    @forelse ($borrowings as $borrowing)
                        <tr class="transition hover:bg-eggshell/70">
                            <td class="px-4 py-4 text-xs font-semibold text-dusk/50">{{ $loop->iteration + ($borrowings->currentPage() - 1) * $borrowings->perPage() }}</td>
                            <td class="px-4 py-4">
                                <p class="font-semibold text-forest">{{ $borrowing->book->title }}</p>
                                <p class="text-xs text-dusk/60">{{ $borrowing->book->author ?? 'Penulis tidak diketahui' }}</p>
                            </td>
                            <td class="px-4 py-4 text-center text-sm font-semibold text-forest">{{ $borrowing->quantity }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold capitalize
                                    @if($borrowing->status === 'processing') border border-sand bg-sand/70 text-dusk/70
                                    @elseif($borrowing->status === 'borrowed') border border-forest/20 bg-forest/10 text-forest
                                    @else border border-mint-300 bg-mint-100 text-forest @endif">
                                    <span class="material-symbols-rounded text-sm">progress_activity</span>
                                    {{ $borrowing->statusLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-xs text-dusk/60">{{ $borrowing->borrowed_at->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-4 text-xs text-dusk/60">{{ $borrowing->return_date->translatedFormat('d M Y') }}</td>
                            <td class="px-4 py-4 text-xs text-dusk/60">
                                {{ $borrowing->notes ? $borrowing->notes : 'Tidak ada catatan tambahan.' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-dusk/60">Kamu belum pernah meminjam buku. Mulai jelajahi katalog sekarang!</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $borrowings->links() }}
    </div>
</x-app-layout>
