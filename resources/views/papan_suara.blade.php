@extends('layouts.app')

@section('title', 'Papan Suara Digital - Aspirasi & Masukan')

@section('content')
<section class="pt-32 pb-8 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-50 text-blue-600 rounded-full text-xs font-bold uppercase tracking-wider mb-4 border border-blue-100">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
            Continual Service Improvement
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">Papan Suara Digital</h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-base">Forum aspirasi dan masukan dari komunitas sekolah untuk layanan IT yang lebih baik. Tekan tombol bantuan di beranda untuk mengirimkan saran Anda.</p>
    </div>
</section>

<section class="bg-white pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- Tabs / Filters --}}
    <div class="flex justify-center mb-10">
        <div class="inline-flex bg-gray-100 p-1 rounded-xl">
            <a href="{{ route('papan_suara.index', ['sort' => 'recent']) }}" class="px-6 py-2.5 rounded-lg text-sm font-semibold transition-all {{ $sort === 'recent' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200' }}">
                Terbaru
            </a>
            <a href="{{ route('papan_suara.index', ['sort' => 'top']) }}" class="px-6 py-2.5 rounded-lg text-sm font-semibold transition-all {{ $sort === 'top' ? 'bg-white text-blue-600 shadow-sm' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-200' }}">
                Paling Banyak Dikomentari
            </a>
        </div>
    </div>

    {{-- Daftar Suara --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($allSuggestions as $suggestion)
            <div class="bg-white p-6 rounded-2xl border {{ $suggestion->is_featured ? 'border-indigo-400 ring-2 ring-indigo-50 shadow-md' : 'border-gray-100 shadow-sm' }} hover:shadow-md transition-shadow relative overflow-hidden group flex flex-col h-full">
                <div class="absolute top-0 left-0 w-1 h-full {{ $suggestion->is_featured ? 'bg-indigo-500' : 'bg-blue-500' }}"></div>
                
                @if($suggestion->is_featured)
                <div class="absolute top-0 right-0 bg-indigo-500 text-white text-[9px] font-bold px-2 py-1 rounded-bl-lg uppercase tracking-wider">
                    <span class="flex items-center gap-1">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        Sorotan
                    </span>
                </div>
                @endif

                <div class="flex items-start gap-4 flex-1">
                    <div class="w-10 h-10 rounded-full {{ $suggestion->is_featured ? 'bg-indigo-50 text-indigo-600' : 'bg-blue-50 text-blue-600' }} flex items-center justify-center shrink-0 font-bold">
                        {{ $suggestion->is_anonymous ? '?' : strtoupper(substr($suggestion->name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0 flex flex-col h-full">
                        <div class="flex items-center justify-between gap-4 mb-2">
                            <h4 class="text-sm font-bold text-gray-900 truncate">{{ $suggestion->is_anonymous ? 'Anonim' : $suggestion->name }}</h4>
                            <span class="text-xs text-gray-400 whitespace-nowrap">{{ $suggestion->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="font-semibold text-gray-800 mb-2">{{ $suggestion->title }}</p>
                        <p class="text-sm text-gray-500 leading-relaxed mb-4 flex-1">{{ $suggestion->description }}</p>

                        {{-- Komentar Section --}}
                        <div class="mt-auto pt-4 border-t border-gray-100">
                            <h5 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-3">Komentar ({{ $suggestion->comments->count() }})</h5>
                            
                            <div class="space-y-3 mb-4 max-h-40 overflow-y-auto custom-scrollbar pr-2">
                                @forelse($suggestion->comments as $comment)
                                    <div class="flex gap-3 bg-gray-50/50 p-3 rounded-xl">
                                        <div class="w-7 h-7 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-[10px] shrink-0">
                                            {{ $comment->is_anonymous ? '?' : strtoupper(substr($comment->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-0.5">
                                                <span class="text-xs font-bold text-gray-800">{{ $comment->is_anonymous ? 'Anonim' : $comment->name }}</span>
                                                <span class="text-[10px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                            </div>
                                            <p class="text-xs text-gray-600 leading-relaxed">{{ $comment->content }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400 italic">Belum ada komentar.</p>
                                @endforelse
                            </div>
                            
                            @if(session('comment_success_' . $suggestion->id))
                                <div class="mb-3 p-2 bg-green-50 border border-green-100 text-green-700 rounded-lg text-xs font-medium text-center">
                                    {{ session('comment_success_' . $suggestion->id) }}
                                </div>
                            @endif

                            <form action="{{ route('suggestions.comments.store', $suggestion->id) }}" method="POST" class="flex flex-col gap-2 relative">
                                @csrf
                                <div class="flex gap-2">
                                    <input type="text" name="name" placeholder="Nama (opsional)" class="w-1/2 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-1 focus:ring-blue-500 text-xs">
                                    <div class="flex items-center gap-1.5 w-1/2 justify-end">
                                        <input type="checkbox" name="is_anonymous" id="anon_{{ $suggestion->id }}" value="1" class="w-3.5 h-3.5 text-blue-600 rounded border-gray-300 focus:ring-blue-500">
                                        <label for="anon_{{ $suggestion->id }}" class="text-[10px] font-medium text-gray-500 cursor-pointer">Anonim</label>
                                    </div>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" name="content" required placeholder="Tulis komentar..." class="flex-1 px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg focus:ring-1 focus:ring-blue-500 text-xs text-gray-800 placeholder-gray-400">
                                    <button type="submit" class="px-3 py-2 {{ $suggestion->is_featured ? 'bg-indigo-600 hover:bg-indigo-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white rounded-lg transition-colors flex items-center justify-center shadow-sm">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 text-center">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-blue-400 mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-1">Belum Ada Suara</h3>
                <p class="text-gray-500">Jadilah yang pertama memberikan masukan atau ide untuk layanan kami.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-12">
        {{ $allSuggestions->appends(['sort' => $sort])->links() }}
    </div>
</div>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 3px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: #e5e7eb;
    border-radius: 10px;
}
.custom-scrollbar:hover::-webkit-scrollbar-thumb {
    background-color: #d1d5db;
}
</style>
@endsection
