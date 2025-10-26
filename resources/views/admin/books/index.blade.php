<x-app-layout>
    <x-slot name="pageHeading">
        Kelola Koleksi Buku
    </x-slot>

    <x-slot name="pageDescription">
        Tambah, perbarui, atau hapus informasi buku yang tersedia di perpustakaan.
    </x-slot>

    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div class="space-y-1">
            <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Katalog</p>
            <h2 class="font-display text-2xl text-forest">Daftar Buku</h2>
            <p class="text-sm text-dusk/70">Total {{ $books->total() }} buku terdaftar.</p>
        </div>
        <a href="{{ route('admin.books.create') }}"
            class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-eggshell transition hover:bg-dusk">
            <span class="material-symbols-rounded text-base">add</span>
            Tambah Buku
        </a>
    </div>

    <div class="overflow-hidden rounded-brand border border-sand bg-white/95 shadow-panel">
        <table class="min-w-full divide-y divide-sand text-sm">
            <thead class="bg-eggshell/60">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Buku</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Deskripsi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-[0.3em] text-dusk/50">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sand/60 bg-white/70">
                @forelse ($books as $book)
                    <tr class="transition hover:bg-eggshell/70">
                        <td class="px-4 py-4 text-xs font-semibold text-dusk/50">{{ $loop->iteration + ($books->currentPage() - 1) * $books->perPage() }}</td>
                        <td class="px-4 py-4">
                            <p class="font-semibold text-forest">{{ $book->title }}</p>
                            <p class="text-xs text-dusk/60">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                        </td>
                        <td class="px-4 py-4 text-xs font-medium text-dusk/60">{{ $book->category }}</td>
                        <td class="px-4 py-4">
                            <div class="h-16 w-16 overflow-hidden rounded-2xl border border-sand bg-eggshell">
                                @if ($book->cover_image_path)
                                    <img src="{{ asset('storage/'.$book->cover_image_path) }}" alt="Sampul {{ $book->title }}" class="h-full w-full object-cover" />
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[10px] font-semibold text-dusk/40">No Cover</div>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-4 text-center text-sm font-semibold {{ $book->quantity > 0 ? 'text-mint-600' : 'text-rose-500' }}">{{ $book->quantity }}</td>
                        <td class="px-4 py-4 text-xs leading-relaxed text-dusk/70">
                            <p class="max-w-sm leading-relaxed">{{ \Illuminate\Support\Str::limit($book->description, 120) }}</p>
                        </td>
                        <td class="px-4 py-4">
                            <div class="relative flex flex-col gap-2 text-xs font-semibold">
                                <a href="{{ route('admin.books.edit', $book) }}"
                                    class="inline-flex items-center gap-2 rounded-full border border-mint-300 px-3 py-1 text-forest transition hover:bg-mint-100">
                                    <span class="material-symbols-rounded text-base">edit</span>
                                    Edit
                                </a>
                                <a href="{{ route('admin.books.show', $book) }}"
                                    class="inline-flex items-center gap-2 rounded-full border border-sand px-3 py-1 text-dusk/70 transition hover:bg-eggshell">
                                    <span class="material-symbols-rounded text-base">visibility</span>
                                    Detail
                                </a>
                                <div x-data="{ open: false }" @keydown.escape.window="open = false" class="relative">
                                    <button type="button"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-rose-500 px-3 py-1 text-eggshell transition hover:bg-rose-400"
                                        @click="open = true">
                                        <span class="material-symbols-rounded text-base">delete</span>
                                        Hapus
                                    </button>

                                    <div x-show="open" x-cloak x-transition
                                        @click.outside="open = false"
                                        class="absolute right-0 top-full z-20 mt-2 w-64">
                                        <div class="rounded-2xl border border-rose-100 bg-white/95 p-4 text-xs text-dusk/70 shadow-xl shadow-rose-500/10">
                                            <p class="font-semibold text-forest">Hapus buku ini?</p>
                                            <p class="mt-2 leading-relaxed">Tindakan ini tidak dapat dibatalkan dan akan menghapus data <span class="font-semibold text-rose-500">{{ $book->title }}</span> dari katalog.</p>
                                            <div class="mt-4 flex items-center justify-end gap-2">
                                                <button type="button"
                                                    class="inline-flex items-center gap-2 rounded-full border border-sand px-3 py-1 font-semibold text-dusk/70 transition hover:bg-eggshell"
                                                    @click="open = false">
                                                    Batal
                                                </button>
                                                <form x-ref="deleteForm" method="POST" action="{{ route('admin.books.destroy', $book) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex items-center gap-2 rounded-full bg-rose-500 px-4 py-1 font-semibold text-white transition hover:bg-rose-400"
                                                        @click="open = false">
                                                        Ya, hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-sm text-dusk/60">Belum ada data buku. Tambahkan buku pertama Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $books->links() }}
    </div>
</x-app-layout>
