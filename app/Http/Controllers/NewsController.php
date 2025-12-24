<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Panther\Client;

class NewsController extends Controller
{
    public function index()
    {
        try {
            // ニュース情報を取得
            $news = Cache::remember('news', 3600, function () {
                return $this->getNews();
            });
            
            return view('home.news', compact('news'));
            
        } catch (\Exception $e) {
            Log::error('ニュース一覧取得エラー: ' . $e->getMessage());
            return view('home.news')->with('error', 'ニュースの取得中にエラーが発生しました。');
        }
    }
    
    private function getNews()
    {
        try {
            $client = Client::createChromeClient(null, [
                '--headless',
                '--disable-gpu',
                '--no-sandbox',
            ]);
            
            $crawler = $client->request('GET', 'https://www.hinatazaka46.com/s/official/artist/33?ima=0000');
            
            $news = [];
            $crawler->filter('.p-news__list li a')->each(function ($node) use (&$news) {
                try {
                    $text = trim(preg_replace('/\s+/', ' ', $node->text()));
                    $parts = explode(' ', $text, 3);
                    
                    if (count($parts) >= 3) {
                        $date = $parts[0];
                        $category = $parts[1];
                        $title = $parts[2];
                        $url = $node->attr('href');
                        $baseUrl = 'https://www.hinatazaka46.com';
                        $fullUrl = $baseUrl . $url;
                        
                        // デバッグ情報をログに記録
                        Log::info('ニュースURL: ' . $fullUrl);
                        
                        $news[] = [
                            'date' => $date,
                            'title' => $title,
                            'category' => $category,
                            'url' => $fullUrl
                        ];
                    }
                } catch (\Exception $e) {
                    Log::error('ニュース項目取得エラー: ' . $e->getMessage());
                }
            });
            
            // デバッグ情報をログに記録
            Log::info('ニュース取得結果: ' . count($news) . '件のニュースを取得');
            
            return $news;
        } catch (\Exception $e) {
            Log::error('ニュース取得エラー: ' . $e->getMessage());
            return [];
        }
    }
} 