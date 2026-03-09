@extends('admin_app')

@section('title', 'Laporan Kendala (Tiket)')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Daftar Laporan Kendala</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola tiket masalah yang masuk dari pengguna portal.</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium">Pelapor</th>
                    <th scope="col" class="px-6 py-4 font-medium">Layanan</th>
                    <th scope="col" class="px-6 py-4 font-medium">Kendala</th>
                    <th scope="col" class="px-6 py-4 font-medium">Status</th>
                    <th scope="col" class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($incidents as $incident)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-900">{{ $incident->name }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ $incident->role }} {{ $incident->class_nip ? '- '.$incident->class_nip : '' }}</div>
                        <div class="text-xs text-gray-400 mt-1">{{ $incident->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $incident->service_name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 max-w-sm">
                        <div class="font-medium text-gray-900 mb-1">{{ $incident->category }}</div>
                        <p class="text-gray-500 text-sm line-clamp-2" title="{{ $incident->description }}">{{ $incident->description }}</p>
                    </td>
                    <td class="px-6 py-4">
                        @if($incident->is_resolved)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Terbuka
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        @if(!$incident->is_resolved)
                        <form action="{{ route('admin.incidents.resolve', $incident->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-emerald-600 hover:text-emerald-900 font-medium text-xs px-3 py-1.5 border border-emerald-200 rounded hover:bg-emerald-50 transition-colors" onclick="return confirm('Tandai laporan ini sudah diselesaikan?')">
                                Tandai Selesai
                            </button>
                        </form>
                        @else
                            <span class="text-gray-400 text-xs italic">Telah diselesaikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center justify-center">
                            <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            <p>Belum ada laporan kendala masuk.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
