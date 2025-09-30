<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Users;

use Saray\Loymax\Services\LoymaxSystemApi;

class EmitVirtualService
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
        $url = 'users/' . $personId . '/EmitVirtual';

        $response = $this->loymaxSystemApi->query(
            method: 'PUT',
            path: $url,
            additionalHeaders: [
                'Content-Length: 0'
            ],
        );

        return $response;
    }
}
