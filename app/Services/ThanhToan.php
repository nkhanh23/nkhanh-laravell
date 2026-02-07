<?php

namespace App\Services;

interface ThanhToan
{
    public function pay();
}

class MoMoService implements ThanhToan
{
    public function pay()
    {
        echo 'Thanh toan bang MoMo';
    }
}

class VnPayService implements ThanhToan
{
    public function pay()
    {
        echo ' Thanh toan bang VnPay';
    }
}