<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Deposit;

use Saray\Loymax\Hardcode;
use Saray\Loymax\Services\LoymaxSystemApi;

class DepositService
{
    public function __construct(
        private LoymaxSystemApi $loymaxSystemApi,
    )
    {
    }

    public function query(
        string $loymaxPhone,
        string $type,
        int|float $amount,
        string $description,
    )
    {
        $batchDescription = $description;
        $operationDescription = $description;
        $batchInternalDescription = $description;

        $data = [
            "operations" => [
                [
                    'identifierType' => 'Phone',
                    'identifier' => $loymaxPhone,
                    'description' => $operationDescription,
                    'amount' => $amount,
                ],
            ],
            "lifeTimeDefinition" => [
                "id" => Hardcode::LOYMAX_LIFETIME_DAYS_30,
            ],
            "currency" => [
                "id" => Hardcode::LOYMAX_CURRENCY_DEFAULT,
            ],
            "description" => $batchDescription,
            "internalDescription" => 'site logictim: ' . $batchInternalDescription,
            "type" => $type,
            "legal" => [
                "id" => Hardcode::LEGAL_INTERNET_SHOP,
            ],
            "loyaltyProgram" => [
                "id" => Hardcode::LOYALITY_PROGRAM_INTERNET_SHOP,
            ],
            "partner" => [
                "id" => Hardcode::PARTNER_INTERNET_SHOP,
            ],
        ];

        $url = "deposit";

        $response = $this->loymaxSystemApi->query(
            'PUT',
            $url,
            $data,
        );

        return $response;
    }
}
