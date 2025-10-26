<x-app-layout>
    <x-slot name="pageHeading">
        Jelajahi Koleksi Buku
    </x-slot>

    <x-slot name="pageDescription">
        Temukan buku favoritmu dan ajukan peminjaman secara daring.
    </x-slot>

    <form method="GET" class="form-shell grid gap-4 md:grid-cols-[1fr_auto] md:items-end">
        <div>
            <x-input-label for="q" value="Cari Judul / Penulis" />
            <div class="mt-2 flex items-center gap-3 rounded-full border border-sand bg-white px-4 py-2.5 shadow-inner shadow-forest/5 focus-within:border-mint-400 focus-within:ring-2 focus-within:ring-mint-100">
                <span class="material-symbols-rounded text-dusk/40">search</span>
                <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Masukkan kata kunci"
                    class="w-full border-0 bg-transparent text-sm text-dusk/70 focus:ring-0" />
            </div>
        </div>
        <div class="grid gap-3 md:grid-cols-2 md:items-center">
            <div>
                <x-input-label for="category" value="Kategori" />
                <select id="category" name="category" class="form-control text-sm font-semibold">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item }}" @selected($item === $category)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-3 text-sm font-semibold text-eggshell transition hover:bg-dusk">
                <span class="material-symbols-rounded text-base">filter_alt</span>
                Terapkan Filter
            </button>
        </div>
    </form>

    <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($books as $book)
            <article class="group flex h-full flex-col overflow-hidden rounded-brand border border-sand bg-white/95 shadow-panel transition hover:-translate-y-1">
                <div class="relative h-56 overflow-hidden">
                    @if ($book->cover_image_path)
                        <img src="{{ asset('storage/'.$book->cover_image_path) }}" alt="{{ $book->title }}"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105" />
                    @else
                        <div class="flex h-full w-full items-center justify-center bg-eggshell text-sm font-semibold text-dusk/40">
                            Belum ada gambar
                        </div>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-forest/70 via-forest/20 to-transparent"></div>
                    <div class="absolute left-4 top-4">
                        <span class="inline-flex items-center gap-2 rounded-full border border-white/70 bg-white/90 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-forest">
                            {{ $book->category }}
                        </span>
                    </div>
                </div>
                <div class="flex flex-1 flex-col gap-5 p-6">
                    <div>
                        <h3 class="font-display text-xl text-forest">{{ $book->title }}</h3>
                        <p class="text-xs text-dusk/60">{{ $book->author ?? 'Penulis tidak diketahui' }}</p>
                    </div>
                    <p class="text-sm leading-relaxed text-dusk/70">
                        {{ \Illuminate\Support\Str::limit($book->description, 140) }}
                    </p>
                    <div class="mt-auto flex items-center justify-between text-xs text-dusk/60">
                        <span class="inline-flex items-center gap-2 rounded-full border border-mint-300 bg-mint-100 px-3 py-1 font-semibold text-forest">
                            Stok: {{ $book->quantity }}
                        </span>
                        <a href="{{ route('student.books.show', $book) }}"
                            class="inline-flex items-center gap-2 rounded-full border border-sand px-3 py-1 font-semibold text-forest transition hover:bg-eggshell">
                            <span class="material-symbols-rounded text-base">open_in_new</span>
                            Ajukan Pinjam
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-brand border border-dashed border-sand bg-white/80 p-8 text-center text-sm text-dusk/60">
                Tidak ada buku yang sesuai dengan pencarianmu.
            </div>
        @endforelse
    </div>

    <div>
        {{ $books->links() }}
    </div>
</x-app-layout>
