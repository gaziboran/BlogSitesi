@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">Post Yönetimi</h1>
    @if(session('success'))
        <div class="mb-4 text-green-600">{{ session('success') }}</div>
    @endif
    <h2 class="text-lg font-semibold mb-4">Onay Bekleyenler</h2>
    <div class="space-y-4 mb-8">
        @forelse($pendingPosts as $post)
            <div class="bg-white rounded-lg shadow p-4 flex justify-between items-center">
                <div>
                    <div class="font-semibold">{{ $post->title }}</div>
                    <div class="text-sm text-gray-500">Yazar: {{ $post->user->name }} | {{ $post->created_at->format('d.m.Y H:i') }}</div>
                </div>
                <div class="flex gap-2">
                    <form action="{{ route('admin.posts.approve', $post) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded hover:bg-emerald-700">Onayla</button>
                    </form>
                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Silmek istediğine emin misin?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">Sil</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-gray-500">Onay bekleyen post yok.</div>
        @endforelse
    </div>
    <h2 class="text-lg font-semibold mb-4">Onaylanmış Postlar</h2>
    <div class="space-y-4">
        @forelse($approvedPosts as $post)
            <div class="bg-white rounded-lg shadow p-4 flex justify-between items-center">
                <div>
                    <div class="font-semibold">{{ $post->title }}</div>
                    <div class="text-sm text-gray-500">Yazar: {{ $post->user->name }} | {{ $post->created_at->format('d.m.Y H:i') }}</div>
                </div>
                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Silmek istediğine emin misin?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700">Sil</button>
                </form>
            </div>
        @empty
            <div class="text-gray-500">Onaylanmış post yok.</div>
        @endforelse
    </div>
</div>
@endsection 