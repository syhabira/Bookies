<x-app-layout>
    <x-slot name="pageHeading">
        {{ __('Dashboard') }}
    </x-slot>

    <x-slot name="pageDescription">
        {{ __('Anda berhasil masuk. Gunakan navigasi untuk mulai mengelola koleksi atau melakukan peminjaman.') }}
    </x-slot>

    <div class="rounded-brand border border-sand bg-white/95 p-8 text-sm text-dusk/70 shadow-panel">
        <p class="font-semibold text-forest">
            {{ __("You're logged in!") }}
        </p>
        <p class="mt-2">
            {{ __('Pilih menu di atas sesuai kebutuhan Anda. Selamat bekerja dan selamat membaca!') }}
        </p>
    </div>
</x-app-layout>
