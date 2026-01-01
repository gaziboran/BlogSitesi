@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8 text-white">Canlı Kripto Paralar (Top 250)</h1>
    <div id="crypto-table-wrapper" class="bg-gray-900 rounded-xl shadow-lg p-6">
        <div id="crypto-loading" class="text-gray-400 text-center py-10">Yükleniyor...</div>
        <table id="crypto-table" class="min-w-full hidden">
            <thead>
                <tr class="text-emerald-400 text-left text-sm">
                    <th class="py-2">#</th>
                    <th class="py-2">Coin</th>
                    <th class="py-2">Fiyat (USD)</th>
                    <th class="py-2">24s Değişim</th>
                    <th class="py-2">Piyasa Değeri</th>
                </tr>
            </thead>
            <tbody class="text-gray-200 text-sm"></tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function loadCryptos() {
    document.getElementById('crypto-loading').style.display = 'block';
    document.getElementById('crypto-table').classList.add('hidden');
    try {
        const res = await fetch('https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=250&page=1&sparkline=false');
        const data = await res.json();
        let html = '';
        data.forEach((coin, i) => {
            html += `<tr>
                <td class='py-2'>${i+1}</td>
                <td class='py-2 flex items-center gap-2'>
                    <img src='${coin.image}' alt='${coin.name}' class='w-6 h-6 rounded-full'>
                    <button onclick="showChartModal('${coin.id}', '${coin.name}', '${coin.symbol}', '${coin.image}')" class='font-semibold text-emerald-400 hover:underline focus:outline-none'>${coin.name}</button>
                    <span class='uppercase text-xs text-gray-400 ml-1'>${coin.symbol}</span>
                </td>
                <td class='py-2'>$${coin.current_price.toLocaleString()}</td>
                <td class='py-2 ${coin.price_change_percentage_24h >= 0 ? 'text-green-400' : 'text-red-400'}'>${coin.price_change_percentage_24h ? coin.price_change_percentage_24h.toFixed(2) : '0.00'}%</td>
                <td class='py-2'>$${coin.market_cap.toLocaleString()}</td>
            </tr>`;
        });
        document.querySelector('#crypto-table tbody').innerHTML = html;
        document.getElementById('crypto-loading').style.display = 'none';
        document.getElementById('crypto-table').classList.remove('hidden');
    } catch (e) {
        document.getElementById('crypto-loading').innerText = 'Veri alınamadı.';
    }
}
loadCryptos();
setInterval(loadCryptos, 30000);
</script>

<!-- Modal ve Chart.js -->
<div id="crypto-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 hidden">
    <div class="bg-gray-900 rounded-xl shadow-lg p-6 w-[500px] max-w-full relative">
        <button onclick="closeChartModal()" class="absolute top-2 right-2 text-gray-400 hover:text-red-400 text-2xl">&times;</button>
        <div class="flex items-center gap-3 mb-4">
            <img id="modal-coin-image" src="" alt="" class="w-8 h-8 rounded-full">
            <span id="modal-coin-name" class="text-xl font-bold text-white"></span>
            <span id="modal-coin-symbol" class="uppercase text-xs text-gray-400 ml-1"></span>
        </div>
        <canvas id="cryptoChart" width="460" height="300" style="display:block;"></canvas>
        <div id="modal-loading" class="text-gray-400 text-center py-4">Yükleniyor...</div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function showChartModal(coinId, coinName, coinSymbol, coinImage) {
    document.getElementById('crypto-modal').classList.remove('hidden');
    document.getElementById('modal-coin-name').innerText = coinName;
    document.getElementById('modal-coin-symbol').innerText = coinSymbol;
    document.getElementById('modal-coin-image').src = coinImage;
    document.getElementById('modal-loading').style.display = 'block';
    document.getElementById('cryptoChart').style.display = 'none';
    fetch(`https://api.coingecko.com/api/v3/coins/${coinId}/market_chart?vs_currency=usd&days=7`)
        .then(res => res.json())
        .then(data => {
            const prices = data.prices.map(p => p[1]);
            const labels = data.prices.map(p => {
                const d = new Date(p[0]);
                return `${d.getDate()}.${d.getMonth()+1}`;
            });
            if(window.cryptoChartInstance) window.cryptoChartInstance.destroy();
            const ctx = document.getElementById('cryptoChart').getContext('2d');
            window.cryptoChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Fiyat (USD)',
                        data: prices,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16,185,129,0.1)',
                        tension: 0.2,
                        pointRadius: 0
                    }]
                },
                options: {
                    plugins: { legend: { labels: { color: '#fff' } } },
                    scales: {
                        x: { ticks: { color: '#ccc' }, grid: { color: '#222' } },
                        y: { ticks: { color: '#ccc' }, grid: { color: '#222' } }
                    },
                    responsive: false,
                    maintainAspectRatio: false
                }
            });
            document.getElementById('modal-loading').style.display = 'none';
            document.getElementById('cryptoChart').style.display = 'block';
        });
}
function closeChartModal() {
    document.getElementById('crypto-modal').classList.add('hidden');
    if(window.cryptoChartInstance) window.cryptoChartInstance.destroy();
}
</script>
@endpush 