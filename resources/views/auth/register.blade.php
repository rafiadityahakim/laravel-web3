<x-guest-layout>
    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold uppercase tracking-[0.18em] text-indigo-600">Mulai perjalanan belajarmu</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Buat akun baru</h1>
        <p class="mt-2 text-sm text-slate-600">Simpan ide, rangkuman, dan catatan kuliahmu di satu tempat.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="name" value="Nama lengkap" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="name" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                          placeholder="Nama kamu" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <x-input-label for="email" value="Alamat email" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="email" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="email" name="email" :value="old('email')" required autocomplete="username"
                          placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="password" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="password" name="password" required autocomplete="new-password"
                          placeholder="Minimal 8 karakter" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" class="mb-1.5 text-sm font-medium text-slate-700" />
            <x-text-input id="password_confirmation" class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                          type="password" name="password_confirmation" required autocomplete="new-password"
                          placeholder="Ulangi kata sandi" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-rose-600" />
        </div>

        <x-primary-button class="w-full justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold normal-case tracking-normal hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:ring-indigo-500">
            Buat akun gratis
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a class="font-semibold text-indigo-600 hover:text-indigo-800" href="{{ route('login') }}">Masuk</a>
    </p>
</x-guest-layout>
