@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8 text-white">Onaylanan Yazılar</h1>
    @if(session('success'))
        <div class="mb-4 text-green-400">{{ session('success') }}</div>
    @endif
    <div class="mb-8 text-right">
        @auth
            <a href="{{ route('posts.create') }}" class="bg-emerald-600 text-white px-4 py-2 rounded hover:bg-emerald-700 shadow">+ Yeni Yazı Ekle</a>
        @endauth
    </div>
    @forelse($posts as $post)
        <div class="bg-gray-900 border-2 border-emerald-700 rounded-2xl shadow-2xl p-8 mb-10 text-white transition-transform duration-200 hover:scale-105 hover:shadow-emerald-800/40 hover:border-emerald-400">
            @if($post->image)
                <div class="w-full flex justify-center items-center bg-gray-800 rounded mb-4 border border-gray-800" style="min-height:200px;">
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post görseli" class="max-h-80 object-contain rounded" style="width:auto; max-width:100%; height:auto;">
                </div>
            @endif
            <h2 class="text-2xl font-semibold mb-2">
                <a href="{{ route('posts.show', $post) }}" class="text-emerald-400 hover:underline">{{ $post->title }}</a>
            </h2>
            <div class="text-sm text-gray-400 mb-3">
                Yazar: <span class="font-semibold">
                    {{ $post->user->name }}
                    @if($post->user->is_admin)
                        <span class="inline-flex items-center bg-emerald-700 text-white text-xs font-bold px-2 py-0.5 rounded ml-2">
                            <svg xmlns='http://www.w3.org/2000/svg' class='inline w-4 h-4 mr-1 text-emerald-300' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='3' d='M5 13l4 4L19 7' /></svg>
                            Admin
                        </span>
                    @endif
                </span> | {{ $post->created_at->format('d.m.Y H:i') }}
            </div>
            <div class="mb-4 text-gray-300 line-clamp-3">{{ Str::limit(strip_tags($post->content), 180) }}</div>
            <div class="flex items-center gap-6 mt-2">
                <!-- Beğeni Butonu -->
                @auth
                    <form action="{{ $post->likes->where('user_id', auth()->id())->count() ? route('posts.unlike', $post) : route('posts.like', $post) }}" method="POST">
                        @csrf
                        @if($post->likes->where('user_id', auth()->id())->count())
                            @method('DELETE')
                            <button type="submit" class="flex items-center gap-1 text-emerald-400 font-semibold hover:underline">
                                👍 Beğendin ({{ $post->likes->count() }})
                            </button>
                        @else
                            <button type="submit" class="flex items-center gap-1 text-gray-400 hover:text-emerald-400 font-semibold">
                                👍 Beğen ({{ $post->likes->count() }})
                            </button>
                        @endif
                    </form>
                @else
                    <span class="text-gray-500">👍 {{ $post->likes->count() }} <a href="{{ route('login') }}" class="ml-1 underline hover:text-emerald-400">(Giriş yap & beğen)</a></span>
                @endauth
                <!-- Yorum Butonu -->
                <a href="{{ route('posts.show', $post) }}#yorumlar" class="flex items-center gap-1 text-gray-400 hover:text-emerald-400 font-semibold">
                    💬 Yorumlar ({{ $post->comments->count() }})
                </a>
            </div>
            <!-- Son Yorumlar -->
            @if($post->comments->count())
                <div class="mt-6 bg-gray-800 rounded-lg p-4">
                    <div class="text-sm text-gray-300 font-semibold mb-2 flex items-center">
                        Yorumlar
                        <span class="ml-2 bg-emerald-700 text-white text-xs px-2 py-0.5 rounded">{{ $post->comments->count() }}</span>
                    </div>
                    @foreach($post->comments->sortByDesc('created_at')->take(2) as $comment)
                        <div class="mb-3 pb-3 border-b border-gray-700 last:border-0 last:mb-0 last:pb-0">
                            <div class="flex items-center gap-2 mb-1">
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
                            </div>
                            <div class="text-gray-200 text-sm">{{ $comment->content }}</div>
                        </div>
                    @endforeach
                    @if($post->comments->count() > 2)
                        <a href="{{ route('posts.show', $post) }}#yorumlar" class="text-xs text-emerald-400 hover:underline mt-2 inline-block">Tüm yorumları gör</a>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <div class="text-gray-400">Henüz yazı yok.</div>
    @endforelse
    <div class="mt-8">{{ $posts->links() }}</div>
</div>
@endsection 