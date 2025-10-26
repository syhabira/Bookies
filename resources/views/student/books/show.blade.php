<x-app-layout>
    <x-slot name="pageHeading">
        {{ $book->title }}
    </x-slot>

    <x-slot name="pageDescription">
        Ajukan peminjaman dengan mengisi formulir di samping. Stok tersedia: {{ $book->quantity }} buku.
    </x-slot>

    <div class="grid items-start gap-8 lg:grid-cols-[1.2fr_1fr]">
        <div class="space-y-6 rounded-brand border border-sand bg-white/95 p-6 shadow-panel">
            <div class="relative overflow-hidden rounded-brand border border-sand bg-eggshell aspect-[3/4]">
                @if ($book->cover_image_path)
                    <img src="{{ asset('storage/'.$book->cover_image_path) }}" alt="{{ $book->title }}"
                        class="h-full w-full object-cover object-center" />
                @else
                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-eggshell/70 to-sand/60 text-sm font-semibold text-dusk/40">
                        Belum ada gambar
                    </div>
                @endif
                <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-full border border-white/80 bg-white/90 px-3 py-1 text-xs font-semibold uppercase tracking-[0.3em] text-forest">
                    {{ $book->category }}
                </div>
            </div>

            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 rounded-full border border-mint-300 bg-mint-100 px-3 py-1 text-xs font-semibold text-forest">
                    <span class="material-symbols-rounded text-sm">person</span>
                    {{ $book->author ?? 'Penulis tidak diketahui' }}
                </div>
                <p class="text-sm leading-relaxed text-dusk/70">{{ $book->description }}</p>
            </div>

            <div class="rounded-2xl border border-sand bg-eggshell px-4 py-3 text-xs text-dusk/60">
                Tips: Waktu peminjaman maksimal 14 hari. Pastikan mengembalikan tepat waktu agar akunmu tetap aktif.
            </div>
        </div>

        <div class="form-shell space-y-6">
            <h3 class="font-display text-2xl text-forest">Formulir Peminjaman</h3>
            <p class="mt-1 text-sm text-dusk/70">Lengkapi data berikut untuk mengajukan peminjaman buku.</p>

            <form method="POST" action="{{ route('student.books.borrow', $book) }}" class="space-y-5">
                @csrf

                @if ($book->quantity < 1)
                    <div class="rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-600">
                        Stok buku sedang kosong. Silakan pilih buku lain atau hubungi admin perpustakaan.
                    </div>
                @endif

                <div>
                    <x-input-label for="borrower_name" value="Nama Peminjam" />
                    <x-text-input type="text" id="borrower_name" name="borrower_name"
                        :value="old('borrower_name', auth()->user()->name)" required />
                    <x-input-error :messages="$errors->get('borrower_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="quantity" value="Jumlah Buku" />
                    <x-text-input
                        type="number"
                        id="quantity"
                        name="quantity"
                        min="1"
                        step="1"
                        max='{{ $book->quantity }}'
                        inputmode="numeric"
                        :value="old('quantity', $book->quantity > 0 ? 1 : null)"
                        required
                    />
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="borrowed_at" value="Tanggal Pinjam" />
                        <x-text-input type="date" id="borrowed_at" name="borrowed_at"
                            :value="old('borrowed_at', now()->toDateString())" required />
                        <x-input-error :messages="$errors->get('borrowed_at')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="return_date" value="Tanggal Kembali" />
                        <x-text-input type="date" id="return_date" name="return_date"
                            :value="old('return_date', now()->addDays(7)->toDateString())" required />
                        <x-input-error :messages="$errors->get('return_date')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <x-input-label for="notes" value="Catatan (Opsional)" />
                    <textarea id="notes" name="notes" rows="3" class="form-control"
                        placeholder="Contoh: diperlukan untuk tugas mata pelajaran ...">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                </div>

                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-forest px-5 py-3 text-sm font-semibold text-eggshell transition hover:bg-dusk disabled:cursor-not-allowed disabled:bg-sand disabled:text-dusk/50"
                    @if($book->quantity < 1) disabled @endif>
                    <span class="material-symbols-rounded text-base">bookmark_add</span>
                    Kirim Permintaan Peminjaman
                </button>

                <a href="{{ route('student.books.index') }}"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-sand px-5 py-3 text-sm font-semibold text-dusk/70 transition hover:bg-eggshell">
                    <span class="material-symbols-rounded text-base">arrow_back</span>
                    Kembali ke Katalog
                </a>
            </form>
        </div>
    </div>
</x-app-layout>
