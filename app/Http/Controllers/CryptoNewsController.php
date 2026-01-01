<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CryptoNewsController extends Controller
{
    public function index()
    {
        $gnewsKey = config('services.gnews.key');
        $keywords = ['crypto', 'bitcoin', 'blockchain', 'cryptocurrency', 'coin'];
        $langs = ['en', 'tr'];
        $from = now()->subDays(30)->format('Y-m-d');
        $to = now()->format('Y-m-d');
        $gnews = [];
        foreach ($keywords as $kw) {
            foreach ($langs as $lang) {
                $gnewsEndpoint = 'https://gnews.io/api/v4/search?q=' . urlencode($kw) . '&lang=' . $lang . '&from=' . $from . '&to=' . $to . '&token=' . $gnewsKey;
                $gnewsResponse = Http::get($gnewsEndpoint);
                $gnewsData = $gnewsResponse->successful() ? $gnewsResponse->json() : ['articles' => []];
                if (!empty($gnewsData['articles'])) {
                    $gnews = $gnewsData['articles'];
                    break 2;
                }
            }
        }
        return view('welcome', compact('gnews'));
    }
} 