@extends('admin_app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <h3 class="text-gray-500 text-sm font-medium mb-1">Total Layanan</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $stats['services'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <h3 class="text-gray-500 text-sm font-medium mb-1">Total Laporan</h3>
        <p class="text-3xl font-bold text-gray-900">{{ $stats['incidents'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-red-200 p-6 shadow-sm bg-red-50/30">
        <h3 class="text-red-500 text-sm font-medium mb-1">Belum Selesai (Laporan)</h3>
        <p class="text-3xl font-bold text-red-600">{{ $stats['unresolved_incidents'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-amber-200 p-6 shadow-sm bg-amber-50/30">
        <h3 class="text-amber-600 text-sm font-medium mb-1">Menunggu Review (Saran)</h3>
        <p class="text-3xl font-bold text-amber-600">{{ $stats['pending_suggestions'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-bold text-gray-900">Pengaturan Tampilan Beranda</h2>
        <p class="text-sm text-gray-500 mt-1">Ubah teks utama yang muncul di halaman beranda publik.</p>
    </div>
    
    <div class="p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-4">
                <h3 class="font-medium text-gray-900 border-b pb-2">Bagian Hero</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Hero Singkat</label>
                    <input type="text" name="hero_title" value="{{ $hero_title }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sub-judul Hero</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ $hero_subtitle }}</textarea>
                </div>
            </div>

            <div class="space-y-4 pt-4 border-t">
                <h3 class="font-medium text-gray-900 border-b pb-2">Bagian Profil Singkat</h3>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Profil Singkat</label>
                    <input type="text" name="profil_title" value="{{ $profil_title }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sub-judul Profil Singkat</label>
                    <textarea name="profil_subtitle" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">{{ $profil_subtitle }}</textarea>
                </div>
            </div>

            <div class="pt-4 border-t flex justify-end">
                <button type="submit" class="bg-primary hover:bg-red-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
