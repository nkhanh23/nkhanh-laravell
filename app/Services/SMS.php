<?php

namespace App\Services;

class SmS
{
    private $apiKey;
    public function __construct($apiKey)
    {
        $this->apiKey = $apiKey;
    }

    public function send()
    {
        return 'Gui tin nhan voi key la ' . $this->apiKey;
    }
}
