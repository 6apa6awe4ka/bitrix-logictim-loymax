<?php

namespace Saray\Loymax\Services\LoymaxSystemApi;
namespace Saray\Loymax\Services\LoymaxIntegration\User;

use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class UserBalanceGetService
{
    public function __construct(
        private UsersService $userGetUserService,
    )
    {
    }

    public function getBalance(
        string $loymaxPhone,
    ): int|float|null
    {
        if (!$loymaxPhone) {
            return null;
        }

        $userResponse = $this->userGetUserService->query($loymaxPhone);

        $success = Helper::isSuccessResponse($userResponse);

        $balance = null;

        if ($success) {
            $balance = $this->getBalanceFromUser($userResponse);
        }
        
        return $balance;
    }

    public function getBalanceFromUser(
        ?array $userResponse,
    ): int|float|null
    {
        return $userResponse['data'][0]['balance']['amount'] ?? null;
    }
}
