<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\CategoryContent;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Public kategori listeleme sayfası
     */
    public function index()
    {
        $categories = \App\Models\Category::with('children')->whereNull('parent_id')->get();
        return view('public.categories.index', compact('categories'));
    }

    /**
     * Yeni kategori ekleme
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        Category::create([
            'name' => $request->name,
            'parent_id' => $request->parent_id,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori eklendi!');
    }

    /**
     * Kategori detay ve haberler (postlar) sayfası
     */
    public function show($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->with('children')->firstOrFail();
        // Tüm alt kategorilerin ID'lerini bul
        $categoryIds = $this->getAllCategoryIds($category);
        // Bu kategorilere ait onaylı postları çek
        $posts = \App\Models\Post::whereIn('category_id', $categoryIds)
            ->where('is_approved', true)
            ->latest()->paginate(10);
        // Kategoriye göre RSS feed eşlemesi
        $rssFeeds = [
            // Kripto Paralar
            'bitcoin-btc' => 'https://news.bitcoin.com/feed/',
            'ethereum-eth' => 'https://ethereumworldnews.com/feed/',
            'altcoinler' => 'https://cryptoslate.com/feed/',
            'solana-sol' => 'https://cryptoslate.com/coins/solana/feed/',
            'cardano-ada' => 'https://cryptoslate.com/coins/cardano/feed/',
            'xrp' => 'https://cryptoslate.com/coins/xrp/feed/',
            'meme-coinler' => 'https://cryptoslate.com/coins/memecoin/feed/',
            'ai-coinler' => 'https://cryptoslate.com/coins/ai/feed/',
            'kripto-paralar' => 'https://cointelegraph.com/rss',
            // Geleneksel Piyasalar
            'borsa-istanbul' => 'https://www.borsagundem.com/rss/haberler.xml',
            'nasdaq' => 'https://www.nasdaq.com/feed/rssoutbound',
            'dolar-tl' => 'https://www.borsagundem.com/rss/doviz.xml',
            'altin' => 'https://www.borsagundem.com/rss/altin.xml',
            'fed-faiz-kararlari' => 'https://www.cnbc.com/id/10000664/device/rss/rss.html',
            'geleneksel-piyasalar' => 'https://www.borsagundem.com/rss/haberler.xml',
            // Analizler
            'teknik-analiz' => 'https://cointelegraph.com/tags/technical-analysis/rss',
            'temel-analiz' => 'https://cointelegraph.com/tags/markets/rss',
            'haftalik-piyasa-yorumu' => 'https://cointelegraph.com/rss',
            'uzman-gorusleri' => 'https://cointelegraph.com/rss',
            // Rehber & Eğitim
            'kriptoya-giris' => 'https://cointelegraph.com/rss',
            'nft-nedir' => 'https://cryptoslate.com/coins/nft/feed/',
            'web3-nedir' => 'https://cryptoslate.com/coins/web3/feed/',
            'cuzdanlar-metamask-trust-wallet' => 'https://cointelegraph.com/rss',
            'borsa-kullanimi-binance-paribu-vs' => 'https://cointelegraph.com/rss',
            // Haberler
            'son-dakika' => 'https://cointelegraph.com/rss',
            'gunluk-kripto-ozeti' => 'https://cointelegraph.com/rss',
            'gelistirici-guncellemeleri' => 'https://cointelegraph.com/rss',
            'hack-ve-guvenlik-olaylari' => 'https://cointelegraph.com/rss',
            'haberler' => 'https://cointelegraph.com/rss',
            // Regülasyon & Hukuk
            'turkiyede-kripto-yasalari' => 'https://cointelegraph.com/rss',
            'sec-davalari' => 'https://cointelegraph.com/rss',
            'vergilendirme' => 'https://cointelegraph.com/rss',
            'regulasyon-hukuk' => 'https://cointelegraph.com/rss',
        ];
        $rssItems = null;
        if (isset($rssFeeds[$category->slug])) {
            try {
                $feed = \FeedReader::read($rssFeeds[$category->slug]);
                $rssItems = $feed->get_items(0, 10);
            } catch (\Exception $e) {
                $rssItems = [];
            }
        }
        return view('public.categories.show', compact('category', 'posts', 'rssItems'));
    }

    // Recursive olarak kategori ve alt kategorilerinin ID'lerini döndürür
    private function getAllCategoryIds($category)
    {
        $ids = [$category->id];
        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getAllCategoryIds($child));
        }
        return $ids;
    }

    public function addContent(Category $category)
    {
        return view('categories.add-content', compact('category'));
    }

    public function storeContent(Request $request, Category $category)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('category_contents', 'public');
        }
        CategoryContent::create([
            'category_id' => $category->id,
            'title' => $request->title,
            'content' => $request->content,
            'image' => $imagePath,
            'created_by' => Auth::id(),
        ]);
        return redirect()->route('categories.show', $category)->with('success', 'Kategoriye özel içerik başarıyla eklendi.');
    }
}
