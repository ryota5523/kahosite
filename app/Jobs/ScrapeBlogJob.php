<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Symfony\Component\Panther\Client;
use App\Models\Blog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class ScrapeBlogJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Pantherを使ってブラウザを開く
            $client = Client::createChromeClient(null, [
                '--headless',
                '--disable-gpu',
                '--no-sandbox',
                '--remote-debugging-port=9223',
            ]);
            
            $results = [];
            $page = 0;
            $maxPages = 10; // 最大10ページまで取得

            do {
                // 目的のURLにリクエスト
                $url = "https://www.hinatazaka46.com/s/official/diary/member/list?ima=0000&page={$page}&ct=33&cd=member";
                $crawler = $client->request('GET', $url);

                // 現在のページのブログ数を取得
                $currentPageBlogs = $crawler->filter('.p-blog-article')->count();
                
                if ($currentPageBlogs === 0) {
                    break; // ブログが存在しない場合はループを終了
                }

                // ブログの記事の写真、タイトル、日付、URLを取得
                $crawler->filter('.p-blog-article')->each(function ($node) use (&$results) {
                    try {
                        // タイトル
                        $title = $node->filter('.c-blog-article__title')->text();

                        // 日付
                        $date = $node->filter('.c-blog-article__date')->text();

                        // 写真（画像のURL）
                        $image = $node->filter('.c-blog-article__text img')->attr('src');

                        // c-button-blog-detail の URL
                        $url = $node->filter('.c-button-blog-detail')->attr('href');
                        $baseUrl = 'https://www.hinatazaka46.com';  // ベースURLを指定
                        $fullUrl = $baseUrl . $url;  // 相対URLを絶対URLに変換

                        // データを配列に格納
                        $results[] = [
                            'title' => $title,
                            'date' => $date,
                            'image' => $image,
                            'url' => $fullUrl,
                        ];
                    } catch (\Exception $e) {
                        Log::error('スクレイピングエラー: ' . $e->getMessage());
                    }
                });

                // デバッグ情報をログに記録
                Log::info("ページ {$page} のスクレイピング完了: {$currentPageBlogs}件のブログを取得");

                $page++;
            } while ($page < $maxPages);

            // デバッグ情報をログに記録
            Log::info('スクレイピング結果: ' . count($results) . '件のブログを取得');

            // データベースに保存する
            foreach ($results as $blog) {
                try {
                    // MySQLに保存
                    Blog::updateOrCreate(
                        ['url' => $blog['url']], // URLで重複をチェック
                        [
                            'title' => $blog['title'],
                            'image' => $blog['image'],
                            'date' => $blog['date']
                        ]
                    );
                } catch (\Exception $e) {
                    Log::error('データベース保存エラー: ' . $e->getMessage());
                }
            }

            // キャッシュをクリア
            Cache::forget('blogs_list');
            Cache::forget('blogs_count');

        } catch (\Exception $e) {
            Log::error('スクレイピングジョブエラー: ' . $e->getMessage());
        }
    }
}
