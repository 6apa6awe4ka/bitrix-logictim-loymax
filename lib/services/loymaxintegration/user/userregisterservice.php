<?php

namespace Saray\Loymax\Services\LoymaxIntegration\User;

use Saray\Loymax\Models\LoymaxUserTable;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxSystemApi\Registration\RegistrationService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\CardsService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\EmitVirtualService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class UserRegisterService
{
    public function __construct(
        private RegistrationService $registrationService,
        private UsersService $usersService,
        private CardsService $cardsService,
        private EmitVirtualService $emitVirtualService,
    )
    {
    }

    public function register(
        $user,
    )
    {
        $personId = null;

        $phone = $user['PERSONAL_PHONE'] ?? null;
        $loymaxPhone = Helper::loymaxPhoneFormat($phone);

        if (!$loymaxPhone) {
            #TODO:
            return;
        }

        $userResponse = $this->usersService->query($loymaxPhone);

        $userResponseSuccess = Helper::isSuccessResponse($userResponse);

        if ($userResponseSuccess) {
            $registerTrigger = empty($userResponse['data']);

            if ($registerTrigger) {
                $registerResponse = $this->registrationService->query(
                    $loymaxPhone,
                    $user['EMAIL'] ?? null,
                    $user['LAST_NAME'] ?? 'Фамилия',
                    $user['NAME'] ?? 'Имя',
                );

                $registerSuccess = Helper::isSuccessResponse($registerResponse);

                if ($registerSuccess) {
                    $personId = $registerResponse['data']['personId'] ?? null;

                    if (!is_int($personId)) {
                        #TODO:
                    }
                }
            } else {
                $personId = $userResponse['data'][0]['id'] ?? null;
                
                if (is_int($personId)) {
                    $cardsResponse = $this->cardsService->query($personId);

                    $cardsResponseSuccess = Helper::isSuccessResponse($cardsResponse);

                    if ($cardsResponseSuccess) {
                        $cardNumber = $cardsResponse['data'][0]['number'] ?? null;

                        if (!$cardNumber) {
                            $emitVirtualResponse = $this->emitVirtualService->query($personId);

                            $emitVirtualResponseSuccess = Helper::isSuccessResponse($emitVirtualResponse);

                            if (!$emitVirtualResponseSuccess) {
                                #TODO:
                            }
                        }
                    } else {
                        #TODO:
                    }
                }
            }
        } else {
            #TODO:
        }

        if (is_int($personId)) {
            LoymaxUserTable::sync(
                (int)$user['ID'],
                $loymaxPhone,
                $personId,
            );
        }
    }
}