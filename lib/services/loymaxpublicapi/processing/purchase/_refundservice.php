<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase;

use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxPublicApi;

class RefundService
{
    public function __construct(
        private LoymaxPublicApi $loymaxPublicApi,
    )
    {
    }

    public function query(
        Purchase $purchase,
    )
    {

    }
}
