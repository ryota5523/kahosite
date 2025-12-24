<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\ScrapeBlogJob;
use Illuminate\Support\Facades\Log;

class ScrapeBlogsCommand extends Command
{
    protected $signature = 'blogs:scrape';
    protected $description = '日向坂46のブログをスクレイピングします';

    public function handle()
    {
        try {
            $this->info('ブログのスクレイピングを開始します...');
            
            // ジョブをディスパッチ
            ScrapeBlogJob::dispatch();
            
            $this->info('スクレイピングジョブをキューに追加しました。');
            $this->info('処理状況はログファイルで確認できます。');
            
        } catch (\Exception $e) {
            Log::error('スクレイピングコマンドエラー: ' . $e->getMessage());
            $this->error('エラーが発生しました: ' . $e->getMessage());
        }
    }
} 