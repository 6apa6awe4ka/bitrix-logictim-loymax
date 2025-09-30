<?php

namespace Saray\Loymax\Models;

use Bitrix\Main\ORM\Data\DataManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ORM\Fields\IntegerField;
use Bitrix\Main\ORM\Fields\StringField;

Loc::loadMessages(__FILE__);

class LoymaxUserTable extends DataManager
{

    const DEFAULT_CACHE_TTL = 0;

    public static function getTableName(): string
    {
        return 'b_saray_loymax_user';
    }

    public static function getUfId(): string
	{
		return 'LOYMAX_USER';
	}

    public static function getMap(): array
    {
        return [
			(new IntegerField('USER_ID'))
				->configurePrimary(),
            new StringField('LOYMAX_PHONE'),
            new IntegerField('LOYMAX_PERSON_ID')
        ];
    }

    public static function sync(
        int $userId,
        string $loymaxPhone,
        int $personId,
    )
    {
        $loymaxUser = LoymaxUserTable::getList(['filter' => ['USER_ID' => $userId]])->fetch() ?: null;
        $newLoymaxUser = [
            'USER_ID' => $userId,
            'LOYMAX_PHONE' => $loymaxPhone,
            'LOYMAX_PERSON_ID' => $personId,
        ];

        if ($loymaxUser) {
            LoymaxUserTable::update(
                $userId,
                $newLoymaxUser,
            );
        } else {
            LoymaxUserTable::add($newLoymaxUser);
        }
    }
}
