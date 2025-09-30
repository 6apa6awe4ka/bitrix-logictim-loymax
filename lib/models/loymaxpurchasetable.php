<?php

namespace Saray\Loymax\Models;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;
use Saray\Loymax\Services\LoymaxIntegration\Dto\Purchase;

Loc::loadMessages(__FILE__);

class LoymaxPurchaseTable extends DataManager
{
    const COLUMN_ORDER_ID = 'ORDER_ID';
    const COLUMN_PREFIX = 'PREFIX';
    const COLUMN_CHEQUE_DATE = 'CHEQUE_DATE';

    const DEFAULT_CACHE_TTL = 0;

    public static function getTableName(): string
    {
        return 'b_saray_loymax_purchase';
    }

    public static function getUfId(): string
	{
		return 'LOYMAX_PURCHASE';
	}

    public static function getMap(): array
    {
        return [
			(new IntegerField(static::COLUMN_ORDER_ID))
				->configurePrimary(),
            new StringField(static::COLUMN_PREFIX),
            new StringField(static::COLUMN_CHEQUE_DATE),
        ];
    }

    public static function savePurchase(
        Purchase $purchase,
    )
    {
        static::add(
            [
                static::COLUMN_ORDER_ID => $purchase->getOrderId(),
                static::COLUMN_PREFIX => $purchase->getPrefix(),
                static::COLUMN_CHEQUE_DATE => $purchase->getChequeDate(),
            ]
        );
    }

    public static function getPurchase(
        int $orderId,
    ): ?Purchase
    {
        $purchase = null;

        $purchaseEntity = LoymaxPurchaseTable::getList(['filter' => ['ORDER_ID' => $orderId]])->fetch();

        if ($purchaseEntity) {
            $purchase = new Purchase(
                (int)$purchaseEntity[static::COLUMN_ORDER_ID],
                $purchaseEntity[static::COLUMN_PREFIX],
                $purchaseEntity[static::COLUMN_CHEQUE_DATE],
            );
        }

        return $purchase;
    }
}
