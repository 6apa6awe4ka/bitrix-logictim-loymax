<?php

namespace Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase;

use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;
use Saray\Loymax\Services\LoymaxPublicApi;

class OperationsCancelService
{
    public function __construct(
        private LoymaxPublicApi $loymaxPublicApi,
    )
    {
    }

    public function query(
        Purchase $purchase,
        string $bonusPaymentOperationId,
    )
    {
        $url = 'processing/purchases/' . $purchase . '/operations/' . $bonusPaymentOperationId;

        $operationId = Helper::generateOperationId();
        $operationDate = Helper::generateOperationDate();

        $data = [
            "operationId" => $operationId,
            "operationDate" => $operationDate,
            // "params" => [
            //     "paramsList" => [
            //         [
            //             "name" => "string",
            //             "value" => "string",
            //             "type" => "String",
            //         ],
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
