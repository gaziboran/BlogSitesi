<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        \App\Models\User::updateOrCreate(
            ['email' => 'g@gmail.com'],
            [
                'name' => 'gazi',
                'password' => Hash::make('123456789'),
                'is_admin' => true,
            ]
        );

        // Üst kategoriler
        $kripto = \App\Models\Category::firstOrCreate([
            'name' => 'Kripto Paralar',
            'parent_id' => null,
            'description' => 'Kripto para dünyasına dair her şey',
        ]);
        $geleneksel = \App\Models\Category::firstOrCreate([
            'name' => 'Geleneksel Piyasalar',
            'parent_id' => null,
            'description' => 'Borsa, döviz, altın ve geleneksel finans',
        ]);
        $analizler = \App\Models\Category::firstOrCreate([
            'name' => 'Analizler',
            'parent_id' => null,
            'description' => 'Piyasa analizleri ve uzman görüşleri',
        ]);
        $rehber = \App\Models\Category::firstOrCreate([
            'name' => 'Rehber & Eğitim',
            'parent_id' => null,
            'description' => 'Kripto ve finans eğitimi',
        ]);
        $haberler = \App\Models\Category::firstOrCreate([
            'name' => 'Haberler',
            'parent_id' => null,
            'description' => 'Güncel gelişmeler ve haberler',
        ]);
        $regulasyon = \App\Models\Category::firstOrCreate([
            'name' => 'Regülasyon & Hukuk',
            'parent_id' => null,
            'description' => 'Yasal düzenlemeler ve hukuki gelişmeler',
        ]);

        // Kripto Paralar alt kategorileri
        $btc = \App\Models\Category::firstOrCreate(['name' => 'Bitcoin (BTC)', 'parent_id' => $kripto->id]);
        $eth = \App\Models\Category::firstOrCreate(['name' => 'Ethereum (ETH)', 'parent_id' => $kripto->id]);
        $altcoinler = \App\Models\Category::firstOrCreate(['name' => 'Altcoinler', 'parent_id' => $kripto->id]);
        $sol = \App\Models\Category::firstOrCreate(['name' => 'Solana (SOL)', 'parent_id' => $kripto->id]);
        $ada = \App\Models\Category::firstOrCreate(['name' => 'Cardano (ADA)', 'parent_id' => $kripto->id]);
        $xrp = \App\Models\Category::firstOrCreate(['name' => 'XRP', 'parent_id' => $kripto->id]);
        $meme = \App\Models\Category::firstOrCreate(['name' => 'Meme Coinler', 'parent_id' => $kripto->id]);
        $ai = \App\Models\Category::firstOrCreate(['name' => 'AI Coinler', 'parent_id' => $kripto->id]);

        // Geleneksel Piyasalar alt kategorileri
        $bist = \App\Models\Category::firstOrCreate(['name' => 'Borsa İstanbul', 'parent_id' => $geleneksel->id]);
        $nasdaq = \App\Models\Category::firstOrCreate(['name' => 'Nasdaq', 'parent_id' => $geleneksel->id]);
        $dolar = \App\Models\Category::firstOrCreate(['name' => 'Dolar/TL', 'parent_id' => $geleneksel->id]);
        $altin = \App\Models\Category::firstOrCreate(['name' => 'Altın', 'parent_id' => $geleneksel->id]);
        $fed = \App\Models\Category::firstOrCreate(['name' => 'Fed Faiz Kararları', 'parent_id' => $geleneksel->id]);

        // Analizler alt kategorileri
        $teknik = \App\Models\Category::firstOrCreate(['name' => 'Teknik Analiz', 'parent_id' => $analizler->id]);
        $temel = \App\Models\Category::firstOrCreate(['name' => 'Temel Analiz', 'parent_id' => $analizler->id]);
        $haftalik = \App\Models\Category::firstOrCreate(['name' => 'Haftalık Piyasa Yorumu', 'parent_id' => $analizler->id]);
        $uzman = \App\Models\Category::firstOrCreate(['name' => 'Uzman Görüşleri', 'parent_id' => $analizler->id]);

        // Rehber & Eğitim alt kategorileri
        $giris = \App\Models\Category::firstOrCreate(['name' => 'Kriptoya Giriş', 'parent_id' => $rehber->id]);
        $nft = \App\Models\Category::firstOrCreate(['name' => 'NFT Nedir?', 'parent_id' => $rehber->id]);
        $web3 = \App\Models\Category::firstOrCreate(['name' => 'Web3 Nedir?', 'parent_id' => $rehber->id]);
        $cuzdan = \App\Models\Category::firstOrCreate(['name' => 'Cüzdanlar (Metamask, Trust Wallet)', 'parent_id' => $rehber->id]);
        $borsa = \App\Models\Category::firstOrCreate(['name' => 'Borsa Kullanımı (Binance, Paribu vs.)', 'parent_id' => $rehber->id]);

        // Haberler alt kategorileri
        $sondakika = \App\Models\Category::firstOrCreate(['name' => 'Son Dakika', 'parent_id' => $haberler->id]);
        $ozet = \App\Models\Category::firstOrCreate(['name' => 'Günlük Kripto Özeti', 'parent_id' => $haberler->id]);
        $gelistirici = \App\Models\Category::firstOrCreate(['name' => 'Geliştirici Güncellemeleri', 'parent_id' => $haberler->id]);
        $hack = \App\Models\Category::firstOrCreate(['name' => 'Hack ve Güvenlik Olayları', 'parent_id' => $haberler->id]);

        // Regülasyon & Hukuk alt kategorileri
        $tr = \App\Models\Category::firstOrCreate(['name' => 'Türkiye\'de Kripto Yasaları', 'parent_id' => $regulasyon->id]);
        $sec = \App\Models\Category::firstOrCreate(['name' => 'SEC Davaları', 'parent_id' => $regulasyon->id]);
        $vergi = \App\Models\Category::firstOrCreate(['name' => 'Vergilendirme', 'parent_id' => $regulasyon->id]);
    }
}
