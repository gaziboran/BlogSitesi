@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-10">
    <div class="mb-4">
        <a href="{{ route('posts.index') }}" class="inline-block bg-gray-800 hover:bg-gray-700 text-gray-200 font-semibold px-4 py-2 rounded transition shadow">
            ← Geri Dön
        </a>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-6 mb-8">
        @if($post->image)
            <div class="w-full flex justify-center items-center bg-gray-800 rounded mb-4 border border-gray-800" style="min-height:200px;">
                <img src="{{ asset('storage/' . $post->image) }}" alt="Post görseli" class="max-h-80 object-contain rounded" style="width:auto; max-width:100%; height:auto;">
            </div>
        @endif
        <h1 class="text-2xl font-bold mb-2 text-white">{{ $post->title }}</h1>
        <div class="text-sm text-gray-400 mb-4">
            Yazar: <span class="font-semibold text-emerald-400">{{ $post->user->name }}</span> | {{ $post->created_at->format('d.m.Y H:i') }}
        </div>
        <div class="prose max-w-none mb-4 text-gray-200">{!! nl2br(e($post->content)) !!}</div>
        <div class="flex items-center gap-4 mb-2">
            <form action="{{ $post->likes->where('user_id', auth()->id())->count() ? route('posts.unlike', $post) : route('posts.like', $post) }}" method="POST">
                @csrf
                @if($post->likes->where('user_id', auth()->id())->count())
                    @method('DELETE')
                    <button type="submit" class="text-emerald-400 font-semibold">👍 Beğendin ({{ $post->likes->count() }})</button>
                @else
                    <button type="submit" class="text-gray-400 hover:text-emerald-400 font-semibold">👍 Beğen ({{ $post->likes->count() }})</button>
                @endif
            </form>
        </div>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl shadow-lg p-6">
        <h2 class="text-lg font-semibold mb-4 text-white">Yorumlar ({{ $post->comments->count() }})</h2>
        @auth
        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-6">
            @csrf
            <textarea name="content" rows="3" required class="w-full rounded-md border-gray-700 bg-gray-800 text-gray-100 focus:border-emerald-500 focus:ring-emerald-500" placeholder="Yorumunuzu yazın..."></textarea>
            <button type="submit" class="mt-2 bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700">Yorum Yap</button>
        </form>
        @endauth
        <div class="space-y-4">
            @forelse($post->comments as $comment)
                <div class="border-b border-gray-800 pb-2">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-emerald-400">
                            {{ $comment->user->name }}
                            @if($comment->user->is_admin)
                                <span class="inline-flex items-center bg-emerald-700 text-white text-xs font-bold px-2 py-0.5 rounded ml-2">
                                    <svg xmlns='http://www.w3.org/2000/svg' class='inline w-4 h-4 mr-1 text-emerald-300' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M5 13l4 4L19 7' /></svg>
                                    Admin
                                </span>
                            @endif
                        </span>
                        <span class="text-xs text-gray-500">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                        @can('delete', $comment)
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Yorumu silmek istediğine emin misin?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-400 text-xs ml-2">Sil</button>
                        </form>
                        @endcan
                    </div>
                    <div class="text-gray-200 mt-1">{{ $comment->content }}</div>
                </div>
            @empty
                <div class="text-gray-500">Henüz yorum yok.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection 