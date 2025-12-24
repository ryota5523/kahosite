<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\BlogController;

class ScrapeBlogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blogs:scrape';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = '日向坂46のブログをスクレイピングします';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('ブログのスクレイピングを開始します...');
        
        $blogController = new BlogController();
        $blogController->scrapeBlog();
        
        $this->info('ブログのスクレイピングが完了しました。');
    }
}
