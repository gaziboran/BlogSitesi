@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-2xl font-bold mb-6">{{ $user->name }} - Kullanıcı Detayı</h1>
    <div class="mb-6">
        <p><strong>E-posta:</strong> {{ $user->email }}</p>
        <p><strong>Toplam Yazı:</strong> {{ $user->posts->count() }}</p>
        <p><strong>Toplam Yorum:</strong> {{ $user->comments->count() }}</p>
        <p><strong>Toplam Beğeni:</strong> {{ $user->likes->count() }}</p>
    </div>
    <div class="mb-8">
        <canvas id="userStatsChart" height="100"></canvas>
    </div>
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-2">Yazılar</h2>
        <ul class="list-disc ml-6">
            @foreach($user->posts as $post)
                <li><a href="{{ route('posts.show', $post) }}" class="text-emerald-600 hover:underline">{{ $post->title }}</a></li>
            @endforeach
        </ul>
    </div>
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-2">Yorumlar</h2>
        <ul class="list-disc ml-6">
            @foreach($user->comments as $comment)
                <li>
                    <span class="text-gray-700">{{ $comment->content }}</span>
                    <span class="text-xs text-gray-500">({{ $comment->created_at->format('d.m.Y H:i') }})</span>
                    <a href="{{ route('posts.show', $comment->post) }}" class="text-emerald-600 hover:underline ml-2">Yazıya Git</a>
                </li>
            @endforeach
        </ul>
    </div>
    <div>
        <h2 class="text-xl font-semibold mb-2">Beğeniler</h2>
        <ul class="list-disc ml-6">
            @foreach($user->likes as $like)
                <li>
                    <a href="{{ route('posts.show', $like->post) }}" class="text-emerald-600 hover:underline">{{ $like->post->title ?? 'Silinmiş Yazı' }}</a>
                    <span class="text-xs text-gray-500">({{ $like->created_at->format('d.m.Y H:i') }})</span>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('userStatsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Yazı', 'Yorum', 'Beğeni'],
            datasets: [{
                label: 'Aktivite',
                data: [{{ $user->posts->count() }}, {{ $user->comments->count() }}, {{ $user->likes->count() }}],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.8)', // emerald
                    'rgba(59, 130, 246, 0.8)', // blue
                    'rgba(251, 191, 36, 0.8)'  // yellow
                ],
                borderRadius: 8,
                borderWidth: 0
            }]
        },
        options: {
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#fff' },
                    grid: { color: '#374151' }
                },
                x: {
                    ticks: { color: '#fff' },
                    grid: { color: '#374151' }
                }
            }
        }
    });
});
</script>
@endpush 