<?php

namespace App\Http\Controllers;

use Symfony\Component\Panther\Client;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use App\Jobs\ScrapeBlogJob;

class BlogController extends Controller
{
    public function scrapeBlog()
    {
        try {
            $client = Client::createChromeClient(null, [
                '--headless',
                '--disable-gpu',
                '--no-sandbox',
            ]);
            
            $baseUrl = 'https://www.hinatazaka46.com';
            $blogs = [];
            
            // 複数のページをスクレイピング（20ページまで）
            for ($page = 1; $page <= 20; $page++) {
                $url = $baseUrl . '/s/official/diary/member/list?ima=0000&page=' . $page;
                Log::info('スクレイピング開始: ' . $url);
                
                $crawler = $client->request('GET', $url);
                
                $crawler->filter('.p-blog__list li a')->each(function ($node) use (&$blogs, $baseUrl) {
                    try {
                        $text = trim(preg_replace('/\s+/', ' ', $node->text()));
                        $parts = explode(' ', $text);
                        
                        if (count($parts) >= 2) {
                            $date = $parts[0] . ' ' . $parts[1];
                            $title = implode(' ', array_slice($parts, 2));
                            $image = $node->filter('img')->attr('src');
                            $url = $node->attr('href');
                            $fullUrl = $baseUrl . $url;
                            
                            // デバッグ情報をログに記録
                            Log::info('ブログ項目取得: ' . $date . ' - ' . $title);
                            
                            $blogs[] = [
                                'date' => $date,
                                'title' => $title,
                                'image' => $image,
                                'url' => $fullUrl
                            ];
                        }
                    } catch (\Exception $e) {
                        Log::error('ブログ項目取得エラー: ' . $e->getMessage());
                    }
                });
                
                // ページ間の待機時間を設定
                sleep(1);
            }
            
            // データベースに保存
            foreach ($blogs as $blog) {
                Blog::updateOrCreate(
                    ['url' => $blog['url']],
                    [
                        'date' => $blog['date'],
                        'title' => $blog['title'],
                        'image' => $blog['image']
                    ]
                );
            }
            
            // デバッグ情報をログに記録
            Log::info('ブログ取得結果: ' . count($blogs) . '件のブログを取得');
            
            return redirect()->route('blog.index')->with('success', 'ブログの取得が完了しました。');
            
        } catch (\Exception $e) {
            Log::error('ブログ取得エラー: ' . $e->getMessage());
            return redirect()->route('blog.index')->with('error', 'ブログの取得中にエラーが発生しました。');
        }
    }

    public function showBlog()
    {
        try {
            // キャッシュからブログ一覧を取得（1時間キャッシュ）
            $blogs = Cache::remember('blogs_list', 3600, function () {
                return Blog::select('id', 'title', 'date', 'image', 'url')
                    ->orderBy('date', 'desc')
                    ->paginate(20) // 1ページあたりの表示数を増やす
                    ->onEachSide(1);
            });
            
            // デバッグ情報をログに記録
            Log::info('ブログ一覧取得: ' . $blogs->count() . '件のブログを表示');
        
            // データをビューに渡す
            return view('home.blog', ['blogs' => $blogs]);
        } catch (\Exception $e) {
            Log::error('ブログ一覧取得エラー: ' . $e->getMessage());
            return view('home.blog', ['blogs' => collect([])])->with('error', 'ブログの取得に失敗しました');
        }
    }

    public function index(Request $request)
    {
        try {
            // ページネーションの設定
            $perPage = 9; // 1ページあたりの表示件数
            $page = $request->get('page', 1);
            
            // キャッシュキーの生成
            $cacheKey = 'blogs_page_' . $page;
            
            // キャッシュからデータを取得
            $blogs = Cache::remember($cacheKey, 3600, function () use ($perPage) {
                return Blog::orderBy('date', 'desc')
                    ->paginate($perPage)
                    ->onEachSide(1);
            });
            
            // 画像の最適化
            $blogs->getCollection()->transform(function ($blog) {
                $blog->image = $this->optimizeImageUrl($blog->image);
                return $blog;
            });
            
            return view('home.blog', compact('blogs'));
            
        } catch (\Exception $e) {
            Log::error('ブログ一覧取得エラー: ' . $e->getMessage());
            return view('home.blog')->with('error', 'ブログの取得中にエラーが発生しました。');
        }
    }
    
    private function optimizeImageUrl($imageUrl)
    {
        return str_replace('original', 'medium', $imageUrl);
    }

    public function checkDatabase()
    {
        try {
            // データベースの内容を取得
            $blogs = Blog::all();
            
            // デバッグ情報をログに記録
            Log::info('データベースの内容:');
            foreach ($blogs as $blog) {
                Log::info('ID: ' . $blog->id . ', タイトル: ' . $blog->title . ', 日付: ' . $blog->date);
            }
            
            return redirect()->route('blog.index')->with('success', 'データベースの内容を確認しました。ログを確認してください。');
            
        } catch (\Exception $e) {
            Log::error('データベース確認エラー: ' . $e->getMessage());
            return redirect()->route('blog.index')->with('error', 'データベースの確認中にエラーが発生しました。');
        }
    }

    public function showDatabase()
    {
        $blogs = Blog::all();
        return view('home.database', ['blogs' => $blogs]);
    }

    public function dumpDatabase()
    {
        $blogs = Blog::all();
        dd($blogs);
    }
}