<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Catatan Mahasiswa | Masuk dan Daftar</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="absolute -left-24 -top-24 h-72 w-72 rounded-full bg-indigo-100/70 blur-3xl"></div>
                <div class="absolute -bottom-28 -right-20 h-80 w-80 rounded-full bg-sky-100/80 blur-3xl"></div>
            </div>
            <section class="relative w-full max-w-md">
                <a href="/" class="mb-7 flex items-center justify-center gap-3 text-slate-900 no-underline">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-600 text-lg font-bold text-white shadow-lg shadow-indigo-200">C</span>
                    <span class="text-lg font-bold tracking-tight">Catatan Mahasiswa</span>
                </a>
                <div class="rounded-3xl border border-white/80 bg-white/95 p-6 shadow-xl shadow-slate-200/70 backdrop-blur sm:p-9">
                    {{ $slot }}
                </div>
                <p class="mt-6 text-center text-xs text-slate-500">
                    Ruang sederhana untuk menyimpan hal-hal penting dalam perjalanan kuliahmu.
                </p>
            </section>
        </main>
    </body>
</html>
