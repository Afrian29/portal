<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Portal Layanan SMKN 1 Limboto</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-blend-overlay flex items-center justify-center min-h-screen">
    
    <div class="w-full max-w-md p-6">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 p-8">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-red-100 text-red-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">Portal Admin</h1>
                <p class="text-gray-500 text-sm mt-1">Silakan login untuk mengelola portal</p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 text-red-600 rounded-xl text-sm border border-red-100 font-medium text-center">
                    Email atau Password salah.
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                    <input type="email" name="email" required autofocus class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-shadow transition-colors" placeholder="admin@smkn1limboto.sch.id">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-shadow transition-colors" placeholder="••••••••">
                </div>
                
                <button type="submit" class="w-full px-6 py-3.5 bg-gray-900 hover:bg-black text-white font-bold rounded-xl shadow-lg transition-all hover:-translate-y-0.5 mt-2">
                    Masuk ke Dashboard
                </button>
            </form>
            
            <div class="mt-8 text-center">
                <a href="{{ route('beranda') }}" class="text-sm font-medium text-gray-400 hover:text-gray-600 transition-colors inline-flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali ke Beranda Publik
                </a>
            </div>
        </div>
    </div>
    
</body>
</html>
