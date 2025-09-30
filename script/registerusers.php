<?php

use Bitrix\Main\UserTable;
use Saray\Loymax\Services\LoymaxSystemApi;
use Saray\Loymax\Services\LoymaxSystemApi\Registration\RegistrationService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserRegisterService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\CardsService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\EmitVirtualService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

$loymaxSystemApi = LoymaxSystemApi::getInstance();

if (!$loymaxSystemApi) {
    print('Соединение с Loymax не настроено');
    return;
}

$registerService = new UserRegisterService(
    new RegistrationService($loymaxSystemApi),
    new UsersService($loymaxSystemApi),
    new CardsService($loymaxSystemApi),
    new EmitVirtualService($loymaxSystemApi),
);


$userId = 0;
$limit = 100;
$userIdFilterKey = 'ID';

$userIdStr = $argv[0] ?? null;

if ($userIdStr) {
    $userId = (int)$userIdStr;

    if ($userId != $userIdStr) {
        print('ID введённого пользователя не корректен');
        return;
    }
}

if ($userId) {
    $userIdFilterKey = '>' . $userIdFilterKey;
}

while (true) {
    $query = UserTable::getList([
        'order' => [
            'ID' => 'ASC',
        ],
        'filter' => [
            $userIdFilterKey => $userId,
        ],
        'limit'  => $limit,
    ]);

    $users = $query->fetchAll();

    if (
        !$users || 
        count($users) < $limit
    ) {
        break;
    }

    foreach ($users as $user) {
        $registerService->register(
            $user,
        );
    }

    $userId = end($users)['ID'];
}

print('Команда успешно выполнена');