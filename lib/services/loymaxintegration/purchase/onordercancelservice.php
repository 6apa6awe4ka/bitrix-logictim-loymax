<?php

namespace Saray\Loymax\Services\LoymaxIntegration\Purchase;

use Saray\Loymax\Models\LoymaxPurchaseTable;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\CancelService;
use Saray\Loymax\Services\LoymaxIntegration\Helper;

class OnOrderCancelService
{
    public function __construct(
        private CancelService $cancelService,
    )
    {
    }

    public function handle(
        int $orderId,
    )
    {
        #TODO: проверка статуса
        $purchase = LoymaxPurchaseTable::getPurchase($orderId);

        if (!$purchase) {
            return;
        }

        $cancelRequest = $this->cancelService->query($purchase);

        $cancelSuccess = Helper::isSuccessResponse($cancelRequest);

        if (!$cancelSuccess) {
            #TODO:
        }
    }
}
