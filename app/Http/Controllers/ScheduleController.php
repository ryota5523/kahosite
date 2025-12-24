<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Panther\Client;

class ScheduleController extends Controller
{
    public function getSchedule()
    {
        try {
            $client = Client::createChromeClient(null, [
                '--headless',
                '--disable-gpu',
                '--no-sandbox',
            ]);
            
            $crawler = $client->request('GET', 'https://www.hinatazaka46.com/s/official/schedule');
            
            $schedule = [];
            $crawler->filter('.p-schedule__list .p-schedule__item')->each(function ($node) use (&$schedule) {
                $date = $node->filter('.p-schedule__date')->text();
                $title = $node->filter('.p-schedule__title')->text();
                $time = $node->filter('.p-schedule__time')->text();
                $location = $node->filter('.p-schedule__location')->text();
                
                $schedule[] = [
                    'date' => $date,
                    'title' => $title,
                    'time' => $time,
                    'location' => $location
                ];
            });
            
            return $schedule;
        } catch (\Exception $e) {
            Log::error('スケジュール取得エラー: ' . $e->getMessage());
            return [];
        }
    }
}
