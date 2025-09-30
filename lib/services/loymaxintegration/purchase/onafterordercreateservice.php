<?php

namespace Saray\Loymax\Services\LoymaxIntegration\Purchase;

use Bitrix\Main\Config\Option;
use Bitrix\Sale\Order;
use Bitrix\Main\Security\Random;
use Saray\Loymax\Models\LoymaxPurchaseTable;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusAvailableService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusPaymentService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\CalculateService;

class OnAfterOrderCreateService
{
    public function __construct(
        private BonusAvailableService $bonusAvailableService,
        private CalculateService $calculateService,
        private BonusPaymentService $bonusPaymentService,
    )
    {
    }

    public function handle(
        Order $order,
        int|float &$amount,
    )
    {
        #TODO: проверка статуса
        $orderId = $order->getId();

        $purchase = LoymaxPurchaseTable::getPurchase($orderId);

        if ($purchase) {
            #TODO: такого не должно происходить
            return;
        }

        $orderPrefix = Option::get('saray.loymax', 'orderPrefix');

        if (!$orderPrefix) {
            $orderPrefix = Random::getString(10, true);
            Option::set('saray.loymax', 'orderPrefix', $orderPrefix);
        }        

        $chequeDate = Helper::generateOperationDate();

        $purchase = new Purchase(
            $orderId,
            $orderPrefix,
            $chequeDate,
        );

        LoymaxPurchaseTable::savePurchase($purchase);

        /* Формально прекалькуляция должна быть еще на странице оформления заказа */
        $bonusAvailableResponse = $this->bonusAvailableService->query(
            $purchase,
            $order,
        );

        $bonusAvailableSuccess = Helper::isSuccessResponse($bonusAvailableResponse);

        if ($bonusAvailableSuccess) {
            if ($amount > 0) {
                $availableAmount = $bonusAvailableResponse['data'][0]['bonusAmount'] ?? 0;

                if ($availableAmount < $amount) {
                    $amount = $availableAmount;
                }

                $calculateResponse = $this->calculateService->query(
                    $purchase,
                    $order,
                    $amount,
                );

                $calculateSuccess = Helper::isSuccessResponse($calculateResponse);

                if ($calculateSuccess) {
                    $bonusPaymentResponse = $this->bonusPaymentService->query(
                        $purchase,
                        $order,
                        $amount,
                    );

                    $bonusPaymentSuccess = Helper::isSuccessResponse($bonusPaymentResponse);

                    if (!$bonusPaymentSuccess) {
                        #TODO:
                    }
                } else {
                    #TODO:
                }
            }
        } else {
            #TODO:
        }
    }
}
