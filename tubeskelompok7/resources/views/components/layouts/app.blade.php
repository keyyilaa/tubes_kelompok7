<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}KemambangGo — Taman Mas Kemambang</title>
    <meta name="description" content="Pesan tiket, cek informasi, kirim keluhan, dan lihat peta Taman Mas Kemambang, Purwokerto.">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="mx-auto max-w-[1440px] px-3 py-3 md:px-10 md:py-10">
        {{ $hero ?? '' }}
        <main class="mt-6 md:mt-10">{{ $slot }}</main>
        <x-footer />
    </div>
    <x-toast />
    @stack('scripts')
</body>
</html>
