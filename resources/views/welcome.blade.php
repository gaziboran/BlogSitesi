@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-emerald-900 to-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold">Blog</h1>
            <form class="flex items-center">
                <input type="text" placeholder="Search..." class="rounded-l px-2 py-1 bg-gray-800 border-none focus:ring-0">
                <button class="bg-emerald-500 px-4 py-1 rounded-r">Go</button>
            </form>
        </div>
        <!-- Paylaşılan İçerikler Butonu -->
        <div class="flex justify-center mb-8">
            <a href="{{ route('posts.index') }}" class="bg-emerald-700 hover:bg-emerald-600 text-white font-semibold px-6 py-3 rounded-lg shadow transition text-lg">
                Paylaşılan İçerikler
            </a>
        </div>

        @auth
            <div class="w-full flex justify-end mb-6 gap-4">
                <a href="{{ route('posts.create') }}" class="bg-emerald-600 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-emerald-700 transition">+ Yeni Yazı Ekle</a>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.posts.index') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-semibold shadow hover:bg-indigo-700 transition">Post Yönetimi</a>
                        @endif
            </div>
                    @endauth

        <!-- Canlı Kripto Paralar -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-2">Canlı Kripto Paralar</h2>
            <div id="crypto-widget" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
                </div>
        <!-- GNews Kripto Haberleri -->
        <div class="mb-8">
            <h2 class="text-xl font-semibold mb-2">GNews Kripto Haberleri</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($gnews ?? [] as $item)
                    <div class="bg-gray-800 p-5 rounded-lg shadow flex flex-col gap-2">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs text-gray-400">{{ isset($item['publishedAt']) ? \Carbon\Carbon::parse($item['publishedAt'])->format('d.m.Y H:i') : '' }}</span>
                        </div>
                        @if(isset($item['url']))
                            <a href="{{ $item['url'] }}" target="_blank" class="text-lg font-bold text-blue-400 hover:underline">{{ $item['title'] ?? 'Başlık yok' }}</a>
                            <a href="{{ $item['url'] }}" target="_blank" class="mt-2 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-1 rounded text-sm font-semibold transition">Kaynağa Git</a>
                        @else
                            <span class="text-lg font-bold text-blue-400">{{ $item['title'] ?? 'Başlık yok' }}</span>
                        @endif
                        <div class="text-gray-300 text-sm line-clamp-3">{{ $item['source']['name'] ?? '' }}</div>
                    </div>
                @empty
                    <div class="text-gray-400">Haber bulunamadı.</div>
                @endforelse
            </div>
        </div>

        <!-- Manşet ve Makaleler -->
        <div class="mb-8">
            <span class="bg-emerald-600 px-3 py-1 rounded text-xs uppercase">Bitcoin</span>
            <h2 class="text-4xl font-bold mt-2 mb-4">Bitcoin Fixas Wonhut a Modern Tariff</h2>
            <div class="text-gray-400 mb-4">20 Ocak 2024 • yazar: Satoshi</div>
            <div class="h-1 bg-emerald-600 w-1/2 mb-6"></div>
        </div>

        <h3 class="text-2xl font-semibold mb-4">Top Articles</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-800 p-6 rounded-lg shadow">
                <span class="bg-emerald-700 px-2 py-1 rounded text-xs">Makale</span>
                <h4 class="text-lg font-bold mt-2 mb-1">How Blockchain Global Financial Updates</h4>
                <p class="text-gray-400 text-sm">Blokzincir dünyasından güncel haberler ve analizler...</p>
                <div class="text-xs text-gray-500 mt-2">21.01.2024</div>
            </div>
            <div class="bg-gray-800 p-6 rounded-lg shadow">
                <span class="bg-emerald-700 px-2 py-1 rounded text-xs">Makale</span>
                <h4 class="text-lg font-bold mt-2 mb-1">Ethereum Yılden Etch-vs. Vydimnt şars Uioiles</h4>
                <p class="text-gray-400 text-sm">Rodch bitinamtur gemenium netcune croalabe titecomen soi pierdintic vato ve.</p>
                <div class="text-xs text-gray-500 mt-2">21.01.2024</div>
                </div>
        </div>
        <!-- Satoshi Nakamoto ve Bitcoin Tarihçesi -->
        <div class="mt-16 bg-gray-900 border-t border-gray-800 py-12 flex flex-col md:flex-row items-center justify-center gap-8">
            <div class="max-w-xl text-center md:text-left">
                <h2 class="text-2xl font-bold mb-2 text-emerald-400">Bitcoin’in Gizemli Yaratıcısı: Satoshi Nakamoto</h2>
                <p class="text-gray-300 mb-3">2008 yılında, Satoshi Nakamoto takma adıyla bir kişi ya da grup, dünyayı değiştiren bir makale yayımladı: <span class="italic">Bitcoin: A Peer-to-Peer Electronic Cash System</span>. 2009’da ilk blok zinciri hayata geçti. Satoshi, 2011’de ortadan kayboldu ve kimliği hâlâ bilinmiyor. Onun ardında bıraktığı kod, fikir ve gizem, bugün milyarlarca insanın ilgisini çekmeye devam ediyor.</p>
                <p class="text-gray-400 italic">“Kim olduğu bilinmeyen bir deha, dijital altının kapılarını araladı. Satoshi Nakamoto, bir isimden fazlası; bir devrimin başlangıcı.”</p>
                </div>
        </div>
        <!-- Kayan Kripto Marquee (marquee etiketiyle) -->
        <div class="w-full bg-gray-900 border-t border-gray-800 py-3 mt-12" style="position:fixed; left:0; bottom:0; z-index:50;">
            <marquee id="crypto-marquee" behavior="scroll" direction="left" scrollamount="6" class="text-lg font-semibold text-emerald-300 flex items-center gap-8 whitespace-nowrap" style="width:100%;">
                Yükleniyor...
            </marquee>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.marquee-track {
  display: inline-block;
  white-space: nowrap;
  will-change: transform;
  animation: marquee-move 30s linear infinite;
}
@keyframes marquee-move {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}
</style>
@endpush
@push('scripts')
<script>
async function loadCrypto() {
    const res = await fetch('https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&ids=bitcoin,ethereum,solana,binancecoin');
    const data = await res.json();
    let html = '';
    data.forEach(coin => {
        html += `
            <div class="bg-gray-800 p-4 rounded flex flex-col items-center">
                <img src="${coin.image}" alt="${coin.name}" class="w-8 h-8 mb-2">
                <div class="font-bold">${coin.name}</div>
                <div class="text-emerald-400 font-mono">$${coin.current_price}</div>
                <div class="text-xs text-gray-400">${coin.symbol.toUpperCase()}</div>
            </div>
        `;
    });
    document.getElementById('crypto-widget').innerHTML = html;
}
loadCrypto();
async function loadMarqueeCoins() {
    const res = await fetch('https://api.coingecko.com/api/v3/coins/markets?vs_currency=usd&order=market_cap_desc&per_page=10&page=1&sparkline=false');
    const data = await res.json();
    let html = '';
    data.forEach(coin => {
        html += `<span style='display:inline-block; margin-right:36px; vertical-align:middle;'>
            <img src='${coin.image}' alt='${coin.symbol}' style='width:24px; height:24px; display:inline-block; vertical-align:middle;'>
            <span style='font-weight:bold; color:#10b981;'>${coin.name} $${coin.current_price}</span>
            <span style='text-transform:uppercase; font-size:12px; color:#94a3b8;'>${coin.symbol}</span>
        </span>`;
    });
    document.getElementById('crypto-marquee').innerHTML = html;
}
loadMarqueeCoins();
</script>
@endpush
