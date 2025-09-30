<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase;

use Bitrix\Sale\Order;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxPublicApi;

class BonusService
{
    public function __construct(
        private LoymaxPublicApi $loymaxPublicApi,
    )
    {
    }

    public function query(
        Purchase $purchase,
        Order $order,
    )
    {
        $url = 'Processing/Purchases/' . $purchase . '/Bonus';
        $operationId = Helper::generateOperationId();
        $operationDate = Helper::generateOperationDate();
        $lines = Helper::makeChequeLines($order);

        $data = [
            "operationId" => $operationId,
            "operationDate" => $operationDate,
            // "cashier" => "string",
            "cheque" => [
                // "number" => "string",
                "date" => $purchase->getChequeDate(),
                "lines" => $lines,
            ],
            // "params" => [
            //     "paramsList" => [
            //         [
            //             "name" => "string",
            //             "value" => "string",
            //             "type" => "String",
            //         ],
            //     ],
            // ],
            // "coupons" => [
            //     [
            //         "number" => "string",
            //     ],
            // ],
            // "pays" => [
            //     [
            //         "type" => "Card",
            //         "amount" => 0,
            //         "details" => "string",
            //     ],
            // ],
        ];

        $response = $this->loymaxPublicApi->query(
            'POST',
            $url,
            $data,
        );

        return $response;
    }
}
