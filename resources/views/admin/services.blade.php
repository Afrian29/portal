@extends('admin_app')

@section('title', 'Kelola Layanan')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <p class="text-gray-500">Kelola daftar layanan yang tampil di beranda portal.</p>
    </div>
    <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="bg-primary hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors border border-transparent">
        + Tambah Layanan
    </button>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach($services as $service)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col">
        <div class="p-6 flex-1">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center 
                    {{ $service->color == 'blue' ? 'bg-blue-50 text-blue-600' : '' }}
                    {{ $service->color == 'green' ? 'bg-emerald-50 text-emerald-600' : '' }}
                    {{ $service->color == 'amber' ? 'bg-amber-50 text-amber-600' : '' }}
                    {{ $service->color == 'purple' ? 'bg-purple-50 text-purple-600' : '' }}
                    {{ !in_array($service->color, ['blue','green','amber','purple']) ? 'bg-gray-100 text-gray-600' : '' }}
                ">
                    {{-- Minimalist abstract icon for admin view based on string --}}
                    @if($service->icon == 'chart')
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                    @else
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                    @endif
                </div>
                <div class="flex space-x-2">
                    <button onclick="editService({{ $service->id }}, {{ json_encode($service) }})" class="text-blue-600 hover:bg-blue-50 p-1.5 rounded transition-colors" title="Edit Layanan">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>

                    <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus permanen layanan ini? Data dan file terkait mungkin hilang.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:bg-red-50 p-1.5 rounded transition-colors" title="Hapus Layanan">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <h3 class="font-bold text-gray-900 text-lg mb-1">{{ $service->name }}</h3>
            <p class="text-xs font-semibold text-gray-500 tracking-wider uppercase mb-3">{{ $service->tagline }}</p>
            <p class="text-gray-600 text-sm line-clamp-3 mb-4">{{ $service->description }}</p>
            
            <a href="{{ $service->url }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 break-all bg-blue-50 px-3 py-1.5 rounded block text-center truncate">
                {{ $service->url }}
            </a>
        </div>
    </div>
    @endforeach
</div>

{{-- MODAL TAMBAH --}}
<div id="modal-add" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="document.getElementById('modal-add').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-white rounded-xl shadow-2xl p-6 overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-6 pb-4 border-b">
            <h3 class="text-xl font-bold text-gray-900">Tambah Layanan Baru</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        
        <form action="{{ route('admin.services.store') }}" method="POST" class="space-y-4">
            @csrf
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
                    <input type="text" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL unik)</label>
                    <input type="text" name="slug" required placeholder="contoh: e-raport" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tagline (Singkat)</label>
                <input type="text" name="tagline" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tema Warna</label>
                <select name="color" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    <option value="blue">Biru (E-Raport)</option>
                    <option value="green">Hijau (LMS)</option>
                    <option value="amber">Kuning (Dapodik)</option>
                    <option value="purple">Ungu (PeKaeL)</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Ikon</label>
                <select name="icon" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                    <option value="chart">Grafik / Chart</option>
                    <option value="book">Buku</option>
                    <option value="database">Database</option>
                    <option value="briefcase">Tas Kerja</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Layanan Asli</label>
                <input type="url" name="url" required placeholder="https://..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Beranda)</label>
                <textarea name="description" required rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap (Halaman Detail)</label>
                <textarea name="long_description" required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div class="pt-4 flex justify-end gap-3 mt-6 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modal-add').classList.add('hidden')" class="px-5 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Batal
                </button>
                <button type="submit" class="bg-primary hover:bg-red-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
                    Simpan Layanan Baru
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT (Dynamic) --}}
<div id="modal-edit" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="document.getElementById('modal-edit').classList.add('hidden')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl bg-white rounded-xl shadow-2xl p-6 overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center mb-6 pb-4 border-b">
            <h3 class="text-xl font-bold text-gray-900">Edit Layanan</h3>
            <button onclick="document.getElementById('modal-edit').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        
        <form id="edit-form" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Layanan</label>
                <input type="text" name="name" id="edit-name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tagline (Singkat)</label>
                <input type="text" name="tagline" id="edit-tagline" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tema Warna</label>
                    <select name="color" id="edit-color" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="blue">Biru (E-Raport)</option>
                        <option value="green">Hijau (LMS)</option>
                        <option value="amber">Kuning (Dapodik)</option>
                        <option value="purple">Ungu (PeKaeL)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Ikon</label>
                    <select name="icon" id="edit-icon" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                        <option value="chart">Grafik / Chart</option>
                        <option value="book">Buku</option>
                        <option value="database">Database</option>
                        <option value="briefcase">Tas Kerja</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Layanan Asli</label>
                <input type="url" name="url" id="edit-url" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Beranda)</label>
                <textarea name="description" id="edit-desc" required rows="2" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap (Halaman Detail)</label>
                <textarea name="long_description" id="edit-long-desc" required rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"></textarea>
            </div>

            <div class="pt-4 flex justify-end gap-3 mt-6 border-t border-gray-200">
                <button type="button" onclick="document.getElementById('modal-edit').classList.add('hidden')" class="px-5 py-2 text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors">
                    Batal
                </button>
                <button type="submit" class="bg-primary hover:bg-red-700 text-white px-5 py-2 rounded-lg font-medium transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function editService(id, service) {
        document.getElementById('edit-form').action = '/admin/services/' + id;
        document.getElementById('edit-name').value = service.name;
        document.getElementById('edit-tagline').value = service.tagline;
        document.getElementById('edit-color').value = service.color;
        document.getElementById('edit-icon').value = service.icon;
        document.getElementById('edit-url').value = service.url;
        document.getElementById('edit-desc').value = service.description;
        document.getElementById('edit-long-desc').value = service.long_description;
        
        document.getElementById('modal-edit').classList.remove('hidden');
    }
</script>
@endsection
