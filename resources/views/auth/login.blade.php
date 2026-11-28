<x-guest-layout>
    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold uppercase tracking-[0.18em] text-indigo-600">Ruang belajar pribadi</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Selamat datang kembali</h1>
        <p class="mt-2 text-sm text-slate-600">Masuk untuk melanjutkan catatan dan ide kuliahmu.</p>
    </div>

    <x-auth-session-status class="mb-4 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Alamat email" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="email" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                          placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <x-input-label for="password" value="Kata sandi" class="text-sm font-medium text-slate-700" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-indigo-600 hover:text-indigo-800" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="password" name="password" required autocomplete="current-password"
                          placeholder="Masukkan kata sandi" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" name="remember">
            Ingat saya di perangkat ini
        </label>

        <x-primary-button class="w-full justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold normal-case tracking-normal hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:ring-indigo-500">
            Masuk ke akun
        </x-primary-button>
    </form>

    <p class="mt-7 border-t border-slate-100 pt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a class="font-semibold text-indigo-600 hover:text-indigo-800" href="{{ route('register') }}">Daftar di sini</a>
    </p>
</x-guest-layout>
