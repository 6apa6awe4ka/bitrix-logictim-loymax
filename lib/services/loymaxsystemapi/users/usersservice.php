<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Users;

use Saray\Loymax\Services\LoymaxSystemApi;

class UsersService
{
    public function __construct(
        private LoymaxSystemApi $loymaxSystemApi,
    )
    {
    }

    public function query(
        string $loymaxPhone,
    )
    {
        if (!$loymaxPhone) {
            return null;
        }

        $url = "users?phone=$loymaxPhone";

        $response = $this->loymaxSystemApi->query(
            'GET',
            $url,
        );

        return $response;
    }
}
