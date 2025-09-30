<?php

namespace Saray\Loymax\Services\LoymaxIntegration\PurchaseHistory;

use Bitrix\Main\UserTable;
use Saray\Loymax\Services\LoymaxIntegration\Helper;
use Saray\Loymax\Services\LoymaxPublicApi;
use Saray\Loymax\Services\LoymaxPublicApi\History\HistoryService;

class UserPurchasesPaginator
{
    public function __construct(
        private HistoryService $historyService,
    )
    {
    }

    public static function getInstance(): ?static
    {
        global $USER;

        $instance = null;

        if ($USER->isAuthorized()) {
            $loymaxSystemApi = null;
            $loymaxPublicApi = null;

            $user = $USER->getId() ?
                UserTable::getList(['filter' => ['ID' => $USER->getId()]])->fetch() :
                null;
            $phone = $user['PERSONAL_PHONE'] ?? null;
            $loymaxPhone = Helper::loymaxPhoneFormat($phone);

            LoymaxPublicApi::getInstance(
                $loymaxPublicApi,
                $loymaxSystemApi,
                $loymaxPhone,
            );
            
            if ($loymaxPublicApi) {
                $instance = new static(
                    new HistoryService($loymaxPublicApi),
                );
            }
        }

        return $instance;
    }

    public function paginate(
        int &$allCount,
        &$userHistory,
        int $offset,
        int $limit,
    ): void
    {
        $allCount = 0;
        $userHistory = [];

        $historyResponse = $this->historyService->query(
            $offset,
            $limit,
        );

        $historyResponseSuccess = Helper::isSuccessResponse($historyResponse);

        if ($historyResponseSuccess) {
            $allCount = $historyResponse['data']['allCount'] ?? 0;
            $userHistory = $historyResponse['data']['rows'] ?? [];
        }
    }
}
