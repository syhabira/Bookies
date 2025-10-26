<x-app-layout>
    <x-slot name="pageHeading">
        Profil Pengguna
    </x-slot>

    <x-slot name="pageDescription">
        Perbarui informasi akun, ganti kata sandi, atau hapus akun bila diperlukan.
    </x-slot>

    <div class="space-y-6">
        <div class="form-shell max-w-3xl">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="form-shell max-w-3xl">
            @include('profile.partials.update-password-form')
        </div>

        <div class="form-shell max-w-3xl border border-rose-200">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
