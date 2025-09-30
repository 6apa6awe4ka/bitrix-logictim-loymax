<?php

namespace Saray\Loymax\Services\LoymaxIntegration\User;

use Saray\Loymax\Hardcode;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LocalStorageService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceGetService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\StatusService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class UserBalanceSyncService
{
    const OPERATION_NAME_SYNC = 'LOYMAX_SYNC';

    public function __construct(
        private LocalStorageService $localStorageService,
        private StatusService $statusService,
        private UsersService $userGetUserService,
        private UserBalanceGetService $userBalanceGetService,
    )
    {
    }

    public function sync(
        array $user,
        &$balance,
    ): void
    {
        if (
            !$user ||
            !\Bitrix\Main\Loader::includeModule("logictim.balls")
        ) {
            return;
        }
        
        $userId = $user['ID'];
        $phone = $user['PERSONAL_PHONE'] ?? null;
        $loymaxPhone = Helper::loymaxPhoneFormat($phone);

        $balance = null;
        $statusId = null;

        if ($loymaxPhone) {
            $userResponse = $this->userGetUserService->query($loymaxPhone);

            $userResponseSuccess = Helper::isSuccessResponse($userResponse);

            if ($userResponseSuccess) {
                $personId = $userResponse['data'][0]['id'] ?? null;

                $balance = $this->userBalanceGetService->getBalanceFromUser($userResponse);

                $lastStatusSyncTs = $this->localStorageService->getLastStatusIdSyncTs();

                if (time() - $lastStatusSyncTs > 10 * 60) {
                    $statusId = $this->getStatusId($personId);
                    
                    if ($statusId !== null) {
                        $mapping = Hardcode::getStatusMapping();
                        $flippedMapping = array_flip($mapping);
                        $groupId = $flippedMapping[$statusId] ?? null;

                        if ($groupId !== null) {
                            $groupId = (string)$groupId;
                            $arGroups = \CUser::GetUserGroup($userId);
            
                            foreach ($arGroups as $index => $arGroupId) {
                                $matchedStatusId = $mapping[$arGroupId] ?? null;

                                if ($matchedStatusId !== null) {
                                    unset($arGroups[$index]);
                                }
                            }

                            $arGroups[] = $groupId;
                        }

                        \CUser::SetUserGroup($userId, array_values($arGroups));
                    }

                    $this->localStorageService->setLastStatusIdSyncTs();
                }
            }

            if ($balance !==  null) {
                \logictimBonusApi::UpdateBonus([
                    'USER_ID' => $userId, 
                    'NEW_BALLANCE' => $balance,
                    'OPERATION_NAME' => static::OPERATION_NAME_SYNC,
                ]);
            }
            #TODO: обработать ошибки когда не доступен лоймакс или нет пользователя
        }
    }

    private function getStatusId(
        ?int $personId,
    ): ?int
    {
        $statusId = null;
        
        if ($personId) {
            $statusResponse = $this->statusService->query($personId);

            $success = Helper::isSuccessResponse($statusResponse);

            if ($success) {
                $statusId = $statusResponse['data'][0]['currentStatus']['id'] ?? null;
            }
        }

        return $statusId;
    }
}
