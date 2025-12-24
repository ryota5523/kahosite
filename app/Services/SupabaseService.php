<?php

namespace App\Services;

use GuzzleHttp\Client;

class SupabaseService
{
    protected $client;
    protected $url;
    protected $key;

    public function __construct()
    {
        $this->url = config('services.supabase.url');
        $this->key = config('services.supabase.key');
        $this->client = new Client([
            'base_uri' => $this->url,
            'headers' => [
                'apikey' => $this->key,
                'Authorization' => 'Bearer ' . $this->key,
                'Content-Type' => 'application/json',
            ],
        ]);
    }

    public function fetchData($table)
    {
        $response = $this->client->get("/rest/v1/{$table}");
        return json_decode($response->getBody(), true);
    }

    public function insertData($table, $data)
    {
        $response = $this->client->post("/rest/v1/{$table}", [
            'json' => $data,
        ]);
        return json_decode($response->getBody(), true);
    }
}
