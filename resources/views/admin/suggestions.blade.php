@extends('admin_app')

@section('title', 'Papan Suara (Saran & Kritik)')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-bold text-gray-900">Moderasi Papan Suara</h2>
            <p class="text-sm text-gray-500 mt-1">Tinjau dan setujui ulasan atau saran sebelum tampil di publik.</p>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="text-xs text-gray-500 uppercase bg-gray-50 border-b">
                <tr>
                    <th scope="col" class="px-6 py-4 font-medium">Pengirim</th>
                    <th scope="col" class="px-6 py-4 font-medium">Saran / Topik</th>
                    <th scope="col" class="px-6 py-4 font-medium text-center">Status Tampil</th>
                    <th scope="col" class="px-6 py-4 font-medium text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($suggestions as $suggestion)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        @if($suggestion->is_anonymous)
                            <div class="font-medium text-gray-500 italic">Anonim</div>
                        @else
                            <div class="font-medium text-gray-900">{{ $suggestion->name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ $suggestion->class_nip }}</div>
                        @endif
                        <div class="text-xs text-gray-400 mt-1">{{ $suggestion->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4 max-w-md">
                        <div class="font-bold text-gray-900 mb-1">{{ $suggestion->title }}</div>
                        <p class="text-gray-500 text-sm whitespace-pre-wrap">{{ $suggestion->description }}</p>
                        
                        {{-- Komentar List --}}
                        @if($suggestion->comments->count() > 0)
                            <div class="mt-3 pt-3 border-t border-gray-100">
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Komentar ({{ $suggestion->comments->count() }})</p>
                                <div class="space-y-2 max-h-32 overflow-y-auto pr-1 text-xs">
                                    @foreach($suggestion->comments as $comment)
                                        <div class="bg-gray-50 p-2 rounded relative group">
                                            <div class="flex justify-between items-start mb-0.5">
                                                <span class="font-bold text-gray-700">{{ $comment->is_anonymous ? 'Anonim' : $comment->name }}</span>
                                                <span class="text-[9px] text-gray-400">{{ $comment->created_at->format('d M, H:i') }}</span>
                                            </div>
                                            <p class="text-gray-600 leading-snug">{{ $comment->content }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($suggestion->is_approved)
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                Ditampilkan Publik
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                Disembunyikan
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <form action="{{ route('admin.suggestions.approve', $suggestion->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-white font-medium text-xs px-3 py-1.5 rounded transition-colors {{ $suggestion->is_approved ? 'bg-amber-500 hover:bg-amber-600' : 'bg-primary hover:bg-red-700' }}">
                                {{ $suggestion->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                            </button>
                        </form>
                        
                        @if($suggestion->is_approved)
                        <form action="{{ route('admin.suggestions.feature', $suggestion->id) }}" method="POST" class="inline-block ml-1">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-white font-medium text-xs px-3 py-1.5 rounded transition-colors {{ $suggestion->is_featured ? 'bg-indigo-500 hover:bg-indigo-600' : 'bg-gray-400 hover:bg-gray-500' }}" title="Sorot di Beranda">
                                <svg class="w-4 h-4 inline-block -mt-0.5" fill="{{ $suggestion->is_featured ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.suggestions.destroy', $suggestion->id) }}" method="POST" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-xs px-2 py-1.5" onclick="return confirm('Hapus permanen saran ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        <p>Belum ada saran masuk di Papan Suara.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
