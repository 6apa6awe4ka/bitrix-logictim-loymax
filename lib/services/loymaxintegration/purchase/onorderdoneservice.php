<?php

namespace Saray\Loymax\Services\LoymaxIntegration\Purchase;

use Bitrix\Sale\Order;
use Saray\Loymax\Models\LoymaxPurchaseTable;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\ConfirmService;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusService;

class OnOrderDoneService
{
    public function __construct(
        private ConfirmService $confirmService,
        private BonusService $bonusService,
    )
    {
    }

    public function handle(
        Order $order,
    )
    {
        $orderId = $order->getId();
        #TODO: проверка статуса
        $purchase = LoymaxPurchaseTable::getPurchase($orderId);

        if (!$purchase) {
            return;
        }

        $bonusResponse = $this->bonusService->query(
            $purchase,
            $order,
        );

        $bonusResponseSuccess = Helper::isSuccessResponse($bonusResponse);

        if ($bonusResponseSuccess) {
            $confirmResponse = $this->confirmService->query($purchase);
            
            $confirmSuccess = Helper::isSuccessResponse($confirmResponse);

            if (!$confirmSuccess) {
                #TODO: статусы для Purchase, крон
            }
        } else {
            #TODO:
        }
    }
}
