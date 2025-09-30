<?php

namespace Saray\Loymax\Controller;

use Saray\Loymax\Services\LocalStorageService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceGetService;
use Saray\Loymax\Services\LoymaxIntegration\User\UserBalanceSyncService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\StatusService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

class LoymaxActions extends \Bitrix\Main\Engine\Controller
{
	public function configureActions()
	{
		return [
			'getBalance' => [
				'prefilters' => [],
			],
		];
	}

	public function getBalanceAction(): array
	{
		$loymaxSystemApi = \Saray\Loymax\Services\LoymaxSystemApi::getInstance();
		$localStorageService = LocalStorageService::getInstance();

		$balance = null;

		if ($loymaxSystemApi) {
			global $USER;
			$user = $USER?->getId() ?
				\Bitrix\Main\UserTable::getList(['filter' => ['ID' => $USER->getId()]])->fetch() :
				null;

			$usersService = new UsersService($loymaxSystemApi);

			$syncService = new UserBalanceSyncService(
				$localStorageService,
				new StatusService($loymaxSystemApi),
				$usersService,
				new UserBalanceGetService($usersService),
			);

			$syncService->sync(
				$user,
				$balance,
			);
		}
		
		return [
			'balance' => $balance,
		];
	}
}