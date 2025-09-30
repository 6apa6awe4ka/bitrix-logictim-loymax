<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Users;

use Saray\Loymax\Services\LoymaxSystemApi;

class CardsService
{
    public function __construct(
        private LoymaxSystemApi $loymaxSystemApi,
    )
    {
    }

    public function query(
        int $personId,
    )
    {
        $url = 'users/' . $personId . '/cards?cardShowMode=Active';

        $cardsResponse = $this->loymaxSystemApi->query(
            'GET',
            $url,
        );

        return $cardsResponse;
    }
}
