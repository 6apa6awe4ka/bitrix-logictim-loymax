<?php

namespace Saray\Loymax\Services\LoymaxIntegration\User;

use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxSystemApi\Deposit\DepositService;

class UserBalanceTransactionService
{
    public function __construct(
        private DepositService $depositService,
    )
    {
    }

    public function deposit(
        string $loymaxPhone,
        int|float $amount,
        string $description,
    ): bool
    {
        if (!\Bitrix\Main\Loader::includeModule("logictim.balls")) {
            return false;
        }

        if (!$loymaxPhone) {
            return false;
        }
        
        $type = 'Deposit';

        if (!$amount) {
            return false;
        } else {
            if ($amount < 0) {
                $type = 'Withdraw';
                $amount = -$amount;
            }
        }

        $depositResponse = $this->depositService->query(
            $loymaxPhone,
            $type,
            $amount,
            $description,
        );

        $depositResponseSuccess = Helper::isSuccessResponse($depositResponse);

        if (!$depositResponseSuccess) {
            return false;
            #TOOD: если не хватает баланса, вернуть сумму списания и подставить в logictimballs event
        }

        return true;
    }
}
