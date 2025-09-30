<?php

namespace Saray\Loymax\EventHandlers;

use Bitrix\Main\Event;
use Bitrix\Main\EventResult;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceTransactionService;
use Bitrix\Main\UserTable;
use Bitrix\Sale\Order;
use Saray\Loymax\Models\LoymaxPurchaseTable;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LocalStorageService;
use Saray\Loymax\Services\LoymaxIntegration\Purchase\OnAfterOrderCreateService;
use Saray\Loymax\Services\LoymaxIntegration\Purchase\OnOrderCancelService;
use Saray\Loymax\Services\LoymaxIntegration\Purchase\OnOrderDoneService;
use Saray\Loymax\Services\LoymaxPublicApi;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusAvailableService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusPaymentService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\CalculateService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\ConfirmService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceGetService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceSyncService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\BonusService;
use Saray\Loymax\Services\LoymaxPublicApi\Processing\Purchase\CancelService;
use Saray\Loymax\Services\LoymaxSystemApi\Deposit\DepositService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class LogictimBallsHandlers
{
    public static function BeforeAddBonusHandler(
        Event $event,
    ): EventResult
    {
        $arFields = $event->getParameters();
        $operationType = $arFields['OPERATION_TYPE'] ?? null;
        $userId = $arFields['USER_ID'] ?? null;

        $user = $userId ?
            UserTable::getList(['filter' => ['ID' => $userId]])->fetch() :
            null;

        $operationName = $arFields['OPERATION_NAME'] ?? null;
        $loymaxTrigger = (
            $user &&
            $operationName !== UserBalanceSyncService::OPERATION_NAME_SYNC
        );

        if ($loymaxTrigger) {
            $phone = $user['PERSONAL_PHONE'] ?? null;
            $loymaxPhone = Helper::loymaxPhoneFormat($phone);

            if ($loymaxPhone) {
                $loymaxPublicApi = null;
                $loymaxSystemApi = null;

                LoymaxPublicApi::getInstance(
                    $loymaxPublicApi,
                    $loymaxSystemApi,
                    $loymaxPhone,
                );
                
                if ($operationType === 'ADD_FROM_ORDER') {
                    if ($loymaxPublicApi) {
                        $orderId = $arFields['ORDER_ID'] ?? null;

                        if (is_int($orderId)) {
                            $order = Order::load($orderId);

                            /* издержки использования событий logictim */
                            $purchase = LoymaxPurchaseTable::getPurchase($orderId);

                            if (!$purchase) {
                                $onAfterOrderCreateService = new OnAfterOrderCreateService(
                                    new BonusAvailableService($loymaxPublicApi),
                                    new CalculateService($loymaxPublicApi),
                                    new BonusPaymentService($loymaxPublicApi),
                                );

                                $amount = 0;

                                $onAfterOrderCreateService->handle(
                                    $order,
                                    $amount,
                                );
                            }
                            /* */

                            $onAfterOrderDoneService = new OnOrderDoneService(
                                new ConfirmService($loymaxPublicApi),
                                new BonusService($loymaxPublicApi),
                            );

                            $onAfterOrderDoneService->handle(
                                $order,
                            );
                        }
                    }
                } else {
                    if ($loymaxSystemApi) {
                        $transactionService = new UserBalanceTransactionService(
                            new DepositService($loymaxSystemApi),
                        );

                        $description = ($arFields['OPERATION_NAME'] ?? ' ');

                        $transactionService->deposit(
                            $loymaxPhone,
                            abs($arFields["ADD_BONUS"]),
                            $description,
                        );
                    }
                }
            }

            # отключение начисления не работает, в таком случае начисление срабатывает дважды
            // $arFields["ADD_BONUS"] = 0;
        }

        return new EventResult($event->getEventType(), $arFields);
    }

    public static function BeforeMinusBonusHandler(
        Event $event,
    ): EventResult
    {
        $arFields = $event->getParameters();
        $operationType = $arFields['OPERATION_TYPE'] ?? null;
        $userId = $arFields['USER_ID'] ?? null;

        $user = $userId ?
            UserTable::getList(['filter' => ['ID' => $userId]])->fetch() :
            null;

        $operationName = $arFields['OPERATION_NAME'] ?? null;
        $loymaxTrigger = (
            $user &&
            $operationName !== UserBalanceSyncService::OPERATION_NAME_SYNC
        );

        if ($loymaxTrigger) {
            $resultMinusBonus = 0;

            $phone = $user['PERSONAL_PHONE'] ?? null;
            $loymaxPhone = Helper::loymaxPhoneFormat($phone);

            if ($loymaxPhone) {
                $loymaxPublicApi = null;
                $loymaxSystemApi = null;

                LoymaxPublicApi::getInstance(
                    $loymaxPublicApi,
                    $loymaxSystemApi,
                    $loymaxPhone,
                );

                $minusBonus = abs($arFields["MINUS_BONUS"]);
                $orderId = $arFields['ORDER_ID'] ?? null;
                
                if ($operationType === 'MINUS_FROM_ORDER') {
                    if ($loymaxPublicApi) {
                        if (is_int($orderId)) {
                            $order = Order::load($orderId);
                            $onAfterOrderCreateService = new OnAfterOrderCreateService(
                                new BonusAvailableService($loymaxPublicApi),
                                new CalculateService($loymaxPublicApi),
                                new BonusPaymentService($loymaxPublicApi),
                            );

                            $onAfterOrderCreateService->handle(
                                $order,
                                $minusBonus,
                            );

                            $resultMinusBonus = $minusBonus;
                        }
                    }
                } elseif ($operationType === 'MINUS_FROM_ORDER_CANCEL') {
                    /* Отмена работает только для неподтверждённых покупок, для подтвержденных надо что-то выдумывать/согласовывать */

                    // if ($loymaxPublicApi) {
                    //     $onOrderCancelService = new OnOrderCancelService(
                    //         new CancelService($loymaxPublicApi),
                    //     );

                    //     $onOrderCancelService->handle($orderId);
                    // }
                } else {
                    if ($loymaxSystemApi) {
                        $usersService = new UsersService($loymaxSystemApi);
                        $transactionService = new UserBalanceTransactionService(
                            new DepositService($loymaxSystemApi),
                        );
                        $balanceService = new UserBalanceGetService(
                            $usersService,
                        );

                        $balance = $balanceService->getBalance($loymaxPhone);

                        if ($balance !== null) {
                            if ($balance < $minusBonus) {
                                $minusBonus = $balance;
                            }

                            $description = ($arFields['OPERATION_NAME'] ?? ' ');

                            $success = $transactionService->deposit(
                                $loymaxPhone,
                                -$minusBonus,
                                $description,
                            );

                            if ($success) {
                                $resultMinusBonus = $minusBonus;
                            }
                        }
                    }
                }
            }

            $arFields["MINUS_BONUS"] = $resultMinusBonus;

            $localStorage = LocalStorageService::getInstance();
            $localStorage->setLastOperationTs();
        }

        return new EventResult($event->getEventType(), $arFields);
    }
}
