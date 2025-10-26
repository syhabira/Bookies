<x-app-layout>
    <x-slot name="pageHeading">
        Tambah Buku Baru
    </x-slot>

    <x-slot name="pageDescription">
        Isi detail buku secara lengkap agar siswa mudah mengenalinya.
    </x-slot>

    <div class="form-shell">
        <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data" class="grid gap-6 md:grid-cols-2">
            @csrf

            <div class="md:col-span-2">
                <x-input-label for="title" value="Judul Buku" />
                <x-text-input type="text" id="title" name="title" :value="old('title')" required
                    placeholder="Misal: Belajar Laravel Modern" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="author" value="Penulis" />
                <x-text-input type="text" id="author" name="author" :value="old('author')"
                    placeholder="Nama penulis" />
                <x-input-error :messages="$errors->get('author')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="category" value="Kategori" />
                <x-text-input type="text" id="category" name="category" :value="old('category')" required
                    placeholder="Contoh: Teknologi" />
                <x-input-error :messages="$errors->get('category')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="quantity" value="Jumlah Stok" />
                <x-text-input type="number" id="quantity" name="quantity" :value="old('quantity', 1)" min="0" required />
                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="cover" value="Gambar Sampul" />
                <input type="file" id="cover" name="cover" accept="image/*" required
                    class="mt-2 w-full rounded-2xl border border-dashed border-sand bg-eggshell px-4 py-5 text-sm text-dusk/70 file:mr-4 file:rounded-full file:border-0 file:bg-forest file:px-4 file:py-2 file:text-xs file:font-semibold file:text-eggshell hover:border-mint-300 focus:border-mint-400 focus:outline-none focus:ring-2 focus:ring-mint-100" />
                <p class="mt-2 text-xs text-dusk/45">Format jpeg, png. Maksimal 2MB.</p>
                <x-input-error :messages="$errors->get('cover')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="description" value="Deskripsi Buku" />
                <textarea id="description" name="description" rows="5" required class="form-control"
                    placeholder="Ceritakan ringkasan menarik mengenai isi buku...">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="md:col-span-2 flex items-center justify-end gap-3">
                <a href="{{ route('admin.books.index') }}"
                    class="inline-flex items-center gap-2 rounded-full border border-sand px-4 py-2 text-sm font-semibold text-dusk/70 transition hover:bg-eggshell">
                    <span class="material-symbols-rounded text-base">arrow_back</span>
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-full bg-forest px-5 py-2 text-sm font-semibold text-eggshell transition hover:bg-dusk">
                    <span class="material-symbols-rounded text-base">save</span>
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
