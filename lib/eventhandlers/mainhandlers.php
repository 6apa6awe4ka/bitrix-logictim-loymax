<?php

namespace Saray\Loymax\EventHandlers;

use Bitrix\Main\Page\Asset;
use Saray\Loymax\Services\LoymaxSystemApi;
use Saray\Loymax\Services\LoymaxSystemApi\Registration\RegistrationService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserRegisterService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\CardsService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\EmitVirtualService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class MainHandlers
{
    public static function OnUserChange(
        $arFields,
    )
    {
        if (!empty($arFields['RESULT'])) {
            $user = $arFields['ID'] ?
                \Bitrix\Main\UserTable::getList(['filter' => ['ID' => $arFields['ID']]])->fetch() :
                null;
            
            $loymaxSystemApi = LoymaxSystemApi::getInstance();

            if ($loymaxSystemApi) {
                $getUserService = new UsersService($loymaxSystemApi);
                $resitrationService = new RegistrationService($loymaxSystemApi);

                $registerService = new UserRegisterService(
                    $resitrationService,
                    $getUserService,
                    new CardsService($loymaxSystemApi),
                    new EmitVirtualService($loymaxSystemApi),
                );

                $registerService->register(
                    $user,
                );
            }
        }
    }

    public static function OnBeforePrologHandler()
    {
        global $USER;
        $request = \Bitrix\Main\Context::getCurrent()->getRequest();

        if (!$request->isAdminSection()) {
            if ($USER->IsAuthorized()) {
                $headerBonusesJsPath = '/bitrix/js/saray.loymax/header-bonuses.js';
                Asset::getInstance()->addJs($headerBonusesJsPath);
            }
        }
    }
}
