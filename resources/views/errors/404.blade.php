<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan | SIM KOS</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen px-4 font-sans text-gray-800">
    <div class="text-center max-w-md bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <div class="w-16 h-16 bg-indigo-50 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <h1 class="text-5xl font-black text-gray-900 mb-2">404</h1>
        <h2 class="text-xl font-bold text-gray-800 mb-2">Halaman Tidak Ditemukan</h2>
        <p class="text-sm text-gray-500 mb-6">Maaf, halaman yang Anda tuju tidak tersedia atau tautan sudah berpindah.</p>
        <a href="{{ url('/dashboard') }}" class="inline-flex items-center px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm rounded-lg shadow-sm transition">
            &larr; Kembali ke Dashboard
        </a>
    </div>
</body>
</html>

