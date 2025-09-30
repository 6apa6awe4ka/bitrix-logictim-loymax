<?php

namespace Saray\Loymax;

class Hardcode
{
    const PARTNER_INTERNET_SHOP = 1;
    const LEGAL_INTERNET_SHOP = 1;
    const LOYALITY_PROGRAM_INTERNET_SHOP = 1;

    const LOYMAX_CURRENCY_DEFAULT = 31;
    const LOYMAX_LIFETIME_DAYS_30 = 5;
    
    public static function getStatusMapping(): array
    {
        return [
            '9' => 1,
            '10' => 2,
            '11' => 3,
            '12' => 4,
        ];
    }
}
