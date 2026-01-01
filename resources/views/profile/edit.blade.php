<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Kullanıcı Aktivite İstatistikleri -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg mb-6">
                <div class="max-w-xl mx-auto">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Aktivite İstatistiklerin</h3>
                    <div class="flex justify-between mb-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-emerald-600">{{ $user->posts_count }}</div>
                            <div class="text-gray-600">Yazı</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $user->comments_count }}</div>
                            <div class="text-gray-600">Yorum</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-yellow-500">{{ $user->likes_count }}</div>
                            <div class="text-gray-600">Beğeni</div>
                        </div>
                    </div>
                    <canvas id="userStatsChart" height="80"></canvas>
                </div>
            </div>
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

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
                data: [{{ $user->posts_count }}, {{ $user->comments_count }}, {{ $user->likes_count }}],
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
                    ticks: { color: '#222' },
                    grid: { color: '#eee' }
                },
                x: {
                    ticks: { color: '#222' },
                    grid: { color: '#eee' }
                }
            }
        }
    });
});
</script>
@endpush
