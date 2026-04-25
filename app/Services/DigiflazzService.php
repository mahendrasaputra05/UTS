<?php

namespace App\Services;

use GuzzleHttp\Client;

class DigiflazzService
{
    protected $client;
    protected $username;
    protected $key;
    protected $baseUrl = 'https://api.digiflazz.com/v1';

    public function __construct()
    {
        $this->client = new Client();
        $this->username = env('DIGIFLAZZ_USERNAME');
        $this->key = env('DIGIFLAZZ_KEY');
    }

    private function generateSign($action)
    {
        return md5($this->username . $this->key . $action);
    }

    public function getProducts()
    {
        $response = $this->client->post($this->baseUrl . '/price-list', [
            'json' => [
                'cmd' => 'prepaid',
                'username' => $this->username,
                'sign' => $this->generateSign('pricelist')
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    public function createTransaction($sku, $customerNo, $refId)
    {
        $response = $this->client->post($this->baseUrl . '/transaction', [
            'json' => [
                'username' => $this->username,
                'buyer_sku_code' => $sku,
                'customer_no' => $customerNo,
                'ref_id' => $refId,
                'sign' => md5($this->username . $this->key . $refId)
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
