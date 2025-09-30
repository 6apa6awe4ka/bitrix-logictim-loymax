<?php

namespace Saray\Loymax\Services\LoymaxIntegration;

use Bitrix\Sale\Order;

class Helper
{
    public static function loymaxPhoneFormat(
        ?string $phone,
    ): ?string
    {
        return $phone ? preg_replace("/[^\d]/", "", $phone) : $phone;
    }
    
    public static function generateOperationId(): string
    {
        return sprintf('operation_%d%d', intval(microtime(true)), random_int(1, 1000));
    }

    public static function generateOperationDate(): string
    {
        return (new \DateTime())->format('Y-m-d\TH:i:s.v\Z');
    }

    public static function isSuccessResponse(
        ?array $response,
    )
    {
        return ($response['result']['state'] ?? null) === 'Success';
    }

    public static function makeChequeLines(
        Order $order
    )
    {
        $lines = [];
        $position = 1;

        foreach ($order->getBasket()->getBasketItems() as $basketItem) {
            $productId = $basketItem->getField('PRODUCT_ID');
            $quantity = $basketItem->getField('QUANTITY');
            $quantity = round((float)$quantity, 2, PHP_ROUND_HALF_UP);
            $price = $basketItem->getField('PRICE');
            $name = $basketItem->getField('NAME');

            $dbProps = \CIBlockElement::GetProperty(
                14,
                $productId,
                array(
                    "sort" => "asc"
                ), 
                array(
                    "CODE"=>"CML2_ARTICLE"
                )
            );

            $prop = $dbProps->Fetch();

            $sku = '';

            if ($prop) {
                $sku = $prop['VALUE'] ?? '';
            }

            $lines[] = [
                "position" => $position,
                "amount" => $price * $quantity,
                "goodsId" => $sku,
                // "barcode" => "string",
                "quantity" => $quantity,
                "name" => $name,
                "price" => $price,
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

            $position++;
        }

        return $lines;
    }
}
