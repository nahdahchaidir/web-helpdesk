<x-guest-layout>

    <h2 class="mb-6 text-center text-2xl font-semibold tracking-tight text-slate-900">Masuk</h2>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#31675f] focus:ring-4 focus:ring-[#31675f]/10">
            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-3">
                <label for="password" class="text-sm font-medium text-slate-700">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-[#31675f] hover:text-[#234f49] hover:underline">Lupa password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#31675f] focus:ring-4 focus:ring-[#31675f]/10">
            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center gap-2.5">
            <input id="remember_me" type="checkbox" name="remember"
                   class="h-4 w-4 cursor-pointer rounded border-slate-300 text-[#31675f] focus:ring-[#31675f]/30">
            <label for="remember_me" class="cursor-pointer text-sm text-slate-600">Ingat saya</label>
        </div>

        <button type="submit" class="w-full rounded-xl bg-[#234f49] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#183d39] focus:outline-none focus:ring-4 focus:ring-[#31675f]/25 active:translate-y-px">
            Masuk
        </button>
    </form>

    <p class="mt-7 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#31675f] hover:text-[#234f49] hover:underline">Daftar</a>
    </p>

</x-guest-layout>
