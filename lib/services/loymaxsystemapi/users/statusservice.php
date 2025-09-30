<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Users;

use Saray\Loymax\Services\LoymaxSystemApi;

class StatusService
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
        $url = 'users/' . $personId . '/status';

        $response = $this->loymaxSystemApi->query(
            'GET',
            $url,
        );

        return $response;
    }
}
