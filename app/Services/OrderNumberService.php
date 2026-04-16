<?php

namespace App\Services;

class OrderNumberService
{
    public function generate(): string
    {
        return 'GDT-'.now()->format('Ymd').'-'.str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
    }
}

