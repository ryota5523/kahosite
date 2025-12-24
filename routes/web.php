<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home.index');
});
Route::get('/profile', function () {
    return view('home.profile');
});
Route::get('/about', function () {
    return view('home.about');
});
Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/scrape', [BlogController::class, 'scrapeBlog'])->name('scrape');
Route::get('/check-db', [BlogController::class, 'checkDatabase'])->name('check.db');
Route::get('/show-db', [BlogController::class, 'showDatabase'])->name('show.db');
Route::get('/dump-db', [BlogController::class, 'dumpDatabase'])->name('dump.db');
Route::get('/schedule', [ScheduleController::class, 'getSchedule'])->name('schedule');

// データベース接続テスト用ルート
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return "MySQLデータベース接続成功！";
    } catch (\Exception $e) {
        return "データベース接続エラー: " . $e->getMessage();
    }
});

require __DIR__.'/auth.php';
