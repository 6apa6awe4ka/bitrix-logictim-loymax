<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase;

use Bitrix\Sale\Order;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxPublicApi;

class BonusAvailableService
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
        $url = 'processing/purchases/' . $purchase . '/bonus/available';
        $operationId = Helper::generateOperationId();
        $lines = Helper::makeChequeLines($order);

        $data = [
            "operationId" => $operationId,
            "operationDate" => $purchase->getChequeDate(),
            // "cashier" => "string",
            "cheque" => [
                // "number" => "string",
                "date" => $purchase->getChequeDate(),
                "lines" => $lines,
            ],
            // "giftCertificateIdentifierModel" => [
            //     "certificateType" => "string",
            //     "denomination" => 0,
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
