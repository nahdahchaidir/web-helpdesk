<x-app-layout>
    <div class="mb-6">
        <div class="mb-1 text-xs font-semibold uppercase tracking-widest text-teal-600">Akun</div>
        <h1 class="text-3xl font-extrabold text-slate-900">Profil</h1>
    </div>

    <div class="space-y-5">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80 sm:p-7">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80 sm:p-7">
            @include('profile.partials.update-password-form')
        </div>
    </div>
</x-app-layout>
