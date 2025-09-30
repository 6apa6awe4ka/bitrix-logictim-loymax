<?php
use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use	Bitrix\Main\ModuleManager;
use Saray\Loymax\EventHandlers\LogictimBallsHandlers;
use Saray\Loymax\EventHandlers\MainHandlers;

class saray_loymax extends CModule
{
	const moduleClassEvents = 'Saray\Loymax\Events';
	const moduleLogictimBallsId = 'logictim.balls';

	var $MODULE_ID;
	var $MODULE_VERSION;
	var $MODULE_VERSION_DATE;
	var $MODULE_NAME;
	var $MODULE_DESCRIPTION;

	var $errors;

	public function __construct()
	{
		Loc::loadMessages(__FILE__);

		include(__DIR__.'/id.php');
		include(__DIR__.'/version.php');

		$this->MODULE_ID = $moduleId;
		$this->MODULE_VERSION = $arModuleVersion['VERSION'];
		$this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
		$this->MODULE_NAME = Loc::getMessage("SARAY_LOYMAX_MODULE_NAME");
		$this->MODULE_DESCRIPTION = str_replace('#BONUS_MODULE_ID', self::moduleLogictimBallsId, Loc::getMessage("SARAY_LOYMAX_MODULE_DESCRIPTION"));

		require_once realpath(__DIR__.'/../include.php');
	}

	public function InstallDB($arParams = [])
	{
		global $DB, $APPLICATION;
		$connection = \Bitrix\Main\Application::getConnection();

		$errors = $DB->RunSQLBatch($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/saray.loymax/install/db/' . $connection->getType() . '/install.sql');

		if (!empty($errors))
		{
			$APPLICATION->ThrowException(implode("", $errors));
			return false;
		}

		ModuleManager::registerModule($this->MODULE_ID);
        return true;
	}

	public function UnInstallDB($arParams = [])
	{
		global $DB, $APPLICATION;
		$connection = \Bitrix\Main\Application::getConnection();

		$errors = $DB->RunSQLBatch($_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/saray.loymax/install/db/' . $connection->getType() . '/uninstall.sql');

		if (!empty($errors))
		{
			$APPLICATION->ThrowException(implode("", $errors));
			return false;
		}
		
		ModuleManager::unRegisterModule($this->MODULE_ID);
		return true;
	}

	public function InstallFiles($arParams = [])
	{
		CopyDirFiles(__DIR__ . '/js/', $_SERVER['DOCUMENT_ROOT'] . BX_ROOT . '/js/' . 'saray.loymax', true, true);
		CopyDirFiles(__DIR__ . '/images/', $_SERVER['DOCUMENT_ROOT'] . BX_ROOT . '/images/' . 'saray.loymax', true, true);
		CopyDirFiles(__DIR__ . '/components/loymax.history', $_SERVER['DOCUMENT_ROOT'] . BX_ROOT . '/components/' . 'saray/loymax.history', true, true);
		return true;
	}

	public function UnInstallFiles()
	{
		DeleteDirFilesEx(BX_ROOT . '/js/' . 'saray.loymax' . '/');
		DeleteDirFilesEx(BX_ROOT . '/images/' . 'saray.loymax' . '/');
		DeleteDirFilesEx(BX_ROOT . '/components/' . 'saray/loymax.history' . '/');
		return true;
	}

	public function DoInstall()
	{
		global $APPLICATION, $step, $errors;

		$errors = false;
		$arrErrors = [];

		if (!ModuleManager::isModuleInstalled(self::moduleLogictimBallsId)) {
			$arrErrors[] = Loc::getMessage("MODULE_BONUSES_REQUIRED") . self::moduleLogictimBallsId;
		}

		if ($arrErrors) {
			$errors = implode("\n", $arrErrors);
		} else {
			$this->InstallFiles();
			$this->InstallDB();
			$this->InstallAgents();
			$this->InstallEvents();
		}

		$APPLICATION->IncludeAdminFile(Loc::getMessage("SARAY_LOYMAX_INSTALL_TITLE"), __DIR__ . "/step1.php");
	}

	public function DoUninstall()
	{
		$this->UnInstallFiles();
		$this->UnInstallDB();
		$this->UnInstallAgents();
		$this->UnInstallEvents();
	}

	private function InstallAgents()
	{
		// CAgent::AddAgent('C::C();',static::$MODULE_ID, 'N', 86400, '', 'Y', '', 100);
	}

	private function UnInstallAgents()
	{
		// CAgent::RemoveAgent('C::C();', static::$MODULE_ID, '');
	}

	public function InstallEvents()
	{
		$eventManager = EventManager::getInstance();
		$eventManager->registerEventHandler("logictim.balls", "BeforeAddBonus", $this->MODULE_ID, LogictimBallsHandlers::class, "BeforeAddBonusHandler");
		$eventManager->registerEventHandler("logictim.balls", "BeforeMinusBonus", $this->MODULE_ID, LogictimBallsHandlers::class, "BeforeMinusBonusHandler");
		$eventManager->registerEventHandler("main", "OnAfterUserAdd", $this->MODULE_ID, MainHandlers::class, "OnUserChange");
		$eventManager->registerEventHandler("main", "OnAfterUserUpdate", $this->MODULE_ID, MainHandlers::class, "OnUserChange");
		$eventManager->registerEventHandler("main", "OnBeforeProlog", $this->MODULE_ID, MainHandlers::class, "OnBeforePrologHandler");
	}

	public function UnInstallEvents()
	{
		$eventManager = EventManager::getInstance();
		$eventManager->unRegisterEventHandler("logictim.balls", "BeforeAddBonus", $this->MODULE_ID, LogictimBallsHandlers::class, "BeforeAddBonusHandler");
		$eventManager->unRegisterEventHandler("logictim.balls", "BeforeMinusBonus", $this->MODULE_ID, LogictimBallsHandlers::class, "BeforeMinusBonusHandler");
		$eventManager->unRegisterEventHandler("main", "OnAfterUserAdd", $this->MODULE_ID, MainHandlers::class, "OnUserChange");
		$eventManager->unRegisterEventHandler("main", "OnAfterUserUpdate", $this->MODULE_ID, MainHandlers::class, "OnUserChange");
		$eventManager->unRegisterEventHandler("main", "OnBeforeProlog", $this->MODULE_ID, MainHandlers::class, "OnBeforePrologHandler");
	}
}
