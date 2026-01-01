@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4 text-white">{{ $category->name }}</h1>
    @if($category->description)
        <div class="mb-6 text-gray-400">{{ $category->description }}</div>
    @endif
    @if($category->categoryContents && $category->categoryContents->count())
        @foreach($category->categoryContents as $content)
            <div class="bg-gray-800 border-l-4 border-emerald-500 rounded-xl shadow-lg p-6 mb-8">
                <div class="flex items-center mb-2">
                    <span class="text-emerald-400 font-bold text-lg mr-2">{{ $content->title }}</span>
                    <span class="text-xs text-gray-400">(Admin tarafından paylaşıldı)</span>
                </div>
                @if($content->image)
                    <div class="w-full flex justify-center items-center bg-gray-900 rounded mb-4 border border-gray-800" style="min-height:180px;">
                        <img src="{{ asset('storage/' . $content->image) }}" alt="Kategori İçeriği Görseli" class="max-h-72 object-contain rounded" style="width:auto; max-width:100%; height:auto;">
                    </div>
                @endif
                <div class="prose max-w-none text-gray-200">{!! nl2br(e($content->content)) !!}</div>
            </div>
        @endforeach
    @endif
    <div class="bg-gray-900 rounded-xl shadow-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-emerald-400">Haberler</h2>
        @if(isset($rssItems) && $rssItems)
            @foreach($rssItems as $item)
                <div class="mb-8 border-b border-gray-700 pb-4">
                    <a href="{{ $item->get_link() }}" target="_blank" class="text-emerald-400 text-lg font-semibold hover:underline">
                        {{ $item->get_title() }}
                    </a>
                    <div class="text-gray-400 text-xs mb-2">{{ $item->get_date('d.m.Y H:i') }}</div>
                    <div class="text-gray-200 text-sm">{{ $item->get_content() }}</div>
                </div>
            @endforeach
        @elseif($posts->count())
            @foreach($posts as $post)
                <div class="bg-gray-800 rounded-lg shadow p-4 mb-6">
                    <h3 class="text-lg font-bold mb-2 text-emerald-300">
                        <a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
                    </h3>
                    <div class="text-sm text-gray-400 mb-2">Yazar: {{ $post->user->name }} | {{ $post->created_at->format('d.m.Y H:i') }}</div>
                    <div class="text-gray-200 mb-2 line-clamp-2">{{ Str::limit(strip_tags($post->content), 120) }}</div>
                </div>
            @endforeach
            <div class="mt-8">{{ $posts->links() }}</div>
        @else
            <div class="text-gray-500">Bu kategoriye ait henüz haber yok.</div>
        @endif
    </div>
</div>
@endsection 