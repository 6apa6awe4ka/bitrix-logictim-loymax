<?php

\Bitrix\Main\Loader::registerAutoLoadClasses(
    'saray.loymax',
    [
        'Saray\Loymax\EventHandlers\LogictimBallsHandlers' => 'lib/eventhandlers/logictimballshandlers.php',
        'Saray\Loymax\Models\LoymaxUserCardTable' => 'lib/models/loymaxusercardtable.php',
        'Saray\Loymax\Services\LoymaxSystemApi' => 'lib/services/loymaxsystemapi.php',
        'Saray\Loymax\LoymaxSystemApi\UserBalanceSyncService' => 'lib/services/loymaxsystemapi/userbalancesyncservice.php',
        'Saray\Loymax\LoymaxSystemApi\UserBalanceTransactionService' => 'lib/services/loymaxsystemapi/userbalancetransactionservice.php',
        'Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService' => 'lib/services/loymaxsystemapi/users/usersservice.php',
        
    ]
);
