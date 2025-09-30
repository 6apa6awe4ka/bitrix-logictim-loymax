<?php

use Saray\Loymax\Services\LocalStorageService;
use Bitrix\Main\UserTable;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceGetService;
use Saray\Loymax\Services\LoymaxSystemApi;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceSyncService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\StatusService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

if (\CModule::IncludeModule("saray.loymax")) {
    
    $localStorage = LocalStorageService::getInstance();

    if (time() - $localStorage->getLastOperationTs() > 60) {
        global $USER;
        $isAuthorized = $USER->IsAuthorized();

        if ($isAuthorized) {
            $user = $isAuthorized ?
                UserTable::getList(['filter' => ['ID' => $USER->getId()]])->fetch() :
                null;

            $loymaxSystemApi = LoymaxSystemApi::getInstance();

            if ($loymaxSystemApi) {
                $usersService = new UsersService($loymaxSystemApi);

                $syncService = new UserBalanceSyncService(
                    $localStorage,
                    new StatusService($loymaxSystemApi),
                    $usersService,
                    new UserBalanceGetService($usersService),
                );
                try {
                    $syncService->sync(
                        $user,
                        $balance,
                    );
                } catch (\Exception $e) {
                }
            }
        }
    }
}
