<x-app-layout>
    <x-slot name="pageHeading">
        Edit Buku
    </x-slot>

    <x-slot name="pageDescription">
        Perbarui informasi buku {{ $book->title }} agar data katalog tetap akurat.
    </x-slot>

    <div class="form-shell">
        <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data" class="grid gap-6 md:grid-cols-2">
            @csrf
            @method('PUT')

            <div class="md:col-span-2">
                <x-input-label for="title" value="Judul Buku" />
                <x-text-input type="text" id="title" name="title" :value="old('title', $book->title)" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="author" value="Penulis" />
                <x-text-input type="text" id="author" name="author" :value="old('author', $book->author)" />
                <x-input-error :messages="$errors->get('author')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="category" value="Kategori" />
                <x-text-input type="text" id="category" name="category" :value="old('category', $book->category)" required />
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="quantity" value="Jumlah Stok" />
                <x-text-input type="number" id="quantity" name="quantity" :value="old('quantity', $book->quantity)" min="0" required />
                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
            </div>

            <div>
                <x-input-label value="Sampul Saat Ini" />
                <div class="mt-2 h-40 w-full overflow-hidden rounded-2xl border border-sand bg-eggshell">
                    @if ($book->cover_image_path)
                        <img src="{{ asset('storage/'.$book->cover_image_path) }}" alt="Sampul {{ $book->title }}" class="h-full w-full object-cover" />
                    @else
                        <div class="flex h-full w-full items-center justify-center text-xs font-semibold text-dusk/40">Belum ada gambar</div>
                    @endif
                </div>
            </div>

            <div>
                <x-input-label for="cover" value="Ganti Sampul" />
                <input type="file" id="cover" name="cover" accept="image/*"
                    class="mt-2 w-full rounded-2xl border border-dashed border-sand bg-eggshell px-4 py-5 text-sm text-dusk/70 file:mr-4 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-eggshell focus:border-mint-400 focus:outline-none focus:ring-2 focus:ring-mint-100" />
                <p class="mt-2 text-xs text-dusk/45">Biarkan kosong jika tidak ingin mengubah gambar.</p>
                <x-input-error :messages="$errors->get('cover')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="description" value="Deskripsi Buku" />
                <textarea id="description" name="description" rows="5" required class="form-control">{{ old('description', $book->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="md:col-span-2 flex items-center justify-end gap-3">
                <a href="{{ route('admin.books.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-2 text-sm font-semibold text-dusk/70 transition hover:bg-eggshell">
                    <span class="material-symbols-rounded text-base">arrow_back</span>
                    Kembali
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2 text-sm font-semibold text-eggshell transition hover:bg-dusk">
                    <span class="material-symbols-rounded text-base">save</span>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
