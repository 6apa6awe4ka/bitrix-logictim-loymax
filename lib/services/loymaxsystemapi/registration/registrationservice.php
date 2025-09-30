<?php

namespace Saray\Loymax\Services\LoymaxSystemApi\Registration;

use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxSystemApi;

class RegistrationService
{
    public function __construct(
        private LoymaxSystemApi $loymaxSystemApi,
    )
    {
    }

    public function query(
        string $loymaxPhone,
        ?string $email,
        string $lastName,
        string $name,
    )
    {
        $url = 'registration';

        $data = [
            "phone" => [
                "phoneNumber" => $loymaxPhone,
                "phoneAttachType" => "Site",
                "phoneAttachSourceId" => "saray.ru",
            ],
            // "acceptTenderOffer" => [
            //     "acceptTenderDate" => "2022-08-02T06:47:48.858Z",
            //     "acceptTenderOfferType" => "Site",
            //     "acceptTenderOfferTypeSourceId" => "string",
            // ],
            // "acceptPersonalDataProcessing" => [
            //     "acceptPersonalDataProcessingDate" => "2022-08-02T06:47:48.858Z",
            //     "acceptPersonalDataProcessingType" => "Site",
            //     "acceptPersonalDataProcessingTypeSourceId" => "string",
            // ],
            "questionsAnswer" => [
                "answers" => [
                    [
                        "questionId" => 5,
                        "value" => $lastName,
                        "tag" => "0",
                        "questionGroupId" => 1,
                    ],
                    [
                        "questionId" => 4,
                        "value" => $name,
                        "tag" => "0",
                        "questionGroupId" => 1,
                    ],
                ],
                "questionsAnswerDate" => Helper::generateOperationDate(),
                "questionsAnswerType" => "Site",
            ],
            "emitVirtual" => true,
            // "setCard" => [
            //     "cardNumber" => "8990000000111",
            //     "cvcCode" => "123",
            // ],
            // "subscriptionsConfirm" => [
            //     "acceptSubscribeToAll" => true,
            //     "acceptSubscribeToAllDate" => "2022-08-02T06:47:48.858Z",
            //     "acceptSubscriptionToAllSourceId" => "string",
            // ],
            // "registrationSourceId" => "string",
            // "referrer" => [
            //     "type" => "CardNumber",
            //     "code" => "string",
            // ],
            // "commonAttributes" => [
            //     [
            //         "logicalName" => "string", 
            //         "value" => "string"
            //     ],
            // ],
            // "statusSystemAttributes" => [
            //     [
            //         "logicalName" => "string",
            //         "statusId" => 0,
            //     ],
            // ],
            // "needToNotify" => false,
            // "timeZone" => "0",
        ];

        if ($email) {
            $data['email'] = [
                "emailAddress" => $email,
                "emailAttachType" => "Site",
                "emailAttachSourceId" => "saray.ru",
            ];
        }

        $response = $this->loymaxSystemApi->query(
            'POST',
            $url,
            $data,
        );

        return $response;
    }
}