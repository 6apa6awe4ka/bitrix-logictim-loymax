<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase;

use Bitrix\Sale\Order;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxPublicApi;

class BonusPaymentService
{
    public function __construct(
        private LoymaxPublicApi $loymaxPublicApi,
    )
    {
    }

    public function query(
        Purchase $purchase,
        Order $order,
        int|float $amount,
    )
    {
        $url = 'processing/purchases/' . $purchase . '/bonus/payment';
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
            "amount" => $amount,
            // "pinCode" => "string",
            // "giftCertificateIdentifierModel" => [
            //     "type" => "Number",
            //     "value" => "string",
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
