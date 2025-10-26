<x-app-layout>
    <x-slot name="pageHeading">
        Detail Buku
    </x-slot>

    <x-slot name="pageDescription">
        Informasi lengkap mengenai buku {{ $book->title }}.
    </x-slot>

    <div class="grid gap-8 md:grid-cols-[1fr_1.2fr]">
        <div class="rounded-brand border border-sand bg-white/95 p-6 shadow-panel">
            <div class="aspect-[3/4] overflow-hidden rounded-brand border border-sand bg-eggshell">
                @if ($book->cover_image_path)
                    <img src="{{ asset('storage/' . $book->cover_image_path) }}" alt="Sampul {{ $book->title }}"
                        class="h-full w-full object-cover" />
                @else
                    <div class="flex h-full w-full items-center justify-center text-sm font-semibold text-dusk/40">
                        Belum ada sampul</div>
                @endif
            </div>
            <div class="mt-6 flex items-center justify-between">
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-mint-300 bg-mint-100 px-3 py-1 text-xs font-semibold text-forest">
                    Stok: {{ $book->quantity }}
                </span>
                <a href="{{ route('admin.books.edit', $book) }}"
                    class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-1.5 text-xs font-semibold text-forest transition hover:bg-eggshell">
                    <span class="material-symbols-rounded text-base">edit</span>
                    Edit
                </a>
            </div>
        </div>

        <div class="space-y-6 rounded-brand border border-sand bg-white/95 p-8 shadow-panel">
            <div>
                <h2 class="font-display text-3xl text-forest">{{ $book->title }}</h2>
                <p class="mt-1 text-sm text-dusk/60">Karya {{ $book->author ?? 'Penulis tidak diketahui' }}</p>
            </div>
            <div class="grid gap-4 text-sm text-dusk/70 md:grid-cols-2">
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Kategori</p>
                    <p class="mt-1 font-medium">{{ $book->category }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Slug</p>
                    <p class="mt-1 font-mono text-xs text-dusk/50">{{ $book->slug }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Ditambahkan</p>
                    <p class="mt-1">{{ $book->created_at->translatedFormat('d M Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Terakhir diperbarui</p>
                    <p class="mt-1">{{ $book->updated_at->translatedFormat('d M Y H:i') }}</p>
                </div>
            </div>

            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-dusk/45">Deskripsi</p>
                <p class="mt-2 leading-relaxed text-dusk/70">{{ $book->description }}</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.books.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-2 text-sm font-semibold text-dusk/70 transition hover:bg-eggshell">
                    <span class="material-symbols-rounded text-base">arrow_back</span>
                    Kembali
                </a>
                <form method="POST" action="{{ route('admin.books.destroy', $book) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-full bg-rose-500 px-5 py-2 text-sm font-semibold text-eggshell transition hover:bg-rose-400">
                        <span class="material-symbols-rounded text-base">delete</span>
                        Hapus Buku
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
