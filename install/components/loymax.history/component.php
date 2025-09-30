<?

use Saray\Loymax\Services\LoymaxIntegration\PurchaseHistory\UserPurchasesPaginator;

 if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

global $USER, $APPLICATION;
if ($USER->IsAuthorized()):
	CModule::IncludeModule("logictim.balls");
	CModule::IncludeModule('iblock');

	$userPurchasesPaginator = UserPurchasesPaginator::getInstance();
	
	$userId = $USER->GetID();
	$rsUser = CUser::GetByID($userId);
	$arUser = $rsUser->Fetch();
	$arUser["USER_GROUPS"] = \CUser::GetUserGroup($userId);
	
	/* Vipolnyaem otpisku / podpisku na uvedomleniya o sgoranii bonusov */
	$request = Bitrix\Main\Application::getInstance()->getContext()->getRequest();
	$subscribe = htmlspecialcharsbx($request->getQuery("lgb_subscribe"));
	$un_subscribe = htmlspecialcharsbx($request->getQuery("lgb_unsubscribe"));
	if($un_subscribe == 'Y')
	{
		global $USER_FIELD_MANAGER;
		$USER_FIELD_MANAGER->Update("USER", $USER->GetID(), array("UF_LGB_SUBSCRIBE" => 0));
	}
	if($subscribe == 'Y')
	{
		global $USER_FIELD_MANAGER;
		$USER_FIELD_MANAGER->Update("USER", $USER->GetID(), array("UF_LGB_SUBSCRIBE" => 1));
	}
	/* Vipolnyaem otpisku / podpisku na uvedomleniya o sgoranii bonusov */

	/* Sostoyanie podoiski na uvedobleniya */
	$arParams["SELECT"] = array("UF_LOGICTIM_BONUS", "UF_LGB_SUBSCRIBE");
	$DBUserBonus = CUser::GetList(($by="ID"),($order="desc"), ["ID" => $USER->GetID()], $arParams);
	if ($arUserBonus = $DBUserBonus->Fetch())
		$arResult["UF_LGB_SUBSCRIBE"] = $arUserBonus["UF_LGB_SUBSCRIBE"];
	/* Sostoyanie podoiski na uvedobleniya */
	
	//Polucaem dostupnoe kolichestvo ballov
	$arResult["USER_BONUS"] = cHelper::UserBallance($USER->GetID());

	/* Poluchaem istoriyu operaciy */
	$arIblocksCode = ['logictim_bonus_operations'];
	if($arParams["OPERATIONS_WAIT"] == 'Y')
		$arIblocksCode = ['logictim_bonus_operations', 'logictim_bonus_wait'];
	$arrSort = ["ID" => $arParams["SORT"]];
	$arSelect = ["ID", "IBLOCK_ID", "IBLOCK_CODE", "NAME", "DATE_CREATE", "PROPERTY_*"];
    $arFilter = ['IBLOCK_CODE' => $arIblocksCode, 'PROPERTY_USER' => $USER->GetID()];

	$defaultLimit = 10;
	
	$page = $_GET['PAGEN_1'] ?? 1;
	$page = $page ? (int)$page : 1;
	
	if ($page < 1) {
		$page = 1;
	}
	
	$limit = $arParams["PAGE_NAVIG_LIST"] ?? $defaultLimit;
	
	if ($limit) {
		$limit = (int)$limit;
	}

	if ($page < 1) {
		$limit = 30;
	}

	$allCount = 0;
	$arElements = [];
	
	if ($userPurchasesPaginator) {
		$userPurchasesPaginator->paginate(
			$allCount,
			$arElements,
			$limit * ($page - 1),
			$limit * $page,
		);

		$arElements = array_map(
			function ($item) {
				$type = $item['type'];

				try {
					$dateCreate = (new DateTime($item['dateTime'], new DateTimeZone('+00:00')))->format('d.m.Y H:i:s');
				} catch (\Exception) {
					$dateCreate = '';
				}

				$res = [
					'ID' => $item['id'],
					'DATE_CREATE' => $dateCreate,
					'NAME' => $item['description'],
				];

				$amount = 0;

				switch ($type) {
					case 'PurchaseData':
						$withdraws = $item['data']['withdraws'] ?? null;
						if (is_array($withdraws)) {
							foreach ($withdraws as $withdraw) {
								$amount += $withdraw['amount']['amount'] ?? 0;
							}
						}
						$rewards = $item['data']['rewards'] ?? null;
						if (is_array($rewards)) {
							foreach ($rewards as $reward) {
								$amount += $reward['amount']['amount'] ?? 0;
							}
						}
						break;
					case 'RewardData':
					case 'WithdrawData':
						$amount = $item['data']['amount']['amount'];
						break;
					default:
						break;
				}

				$res['AMOUNT'] = $amount;

				return $res;
			},
			$arElements,
		);
	}
	$arResult["ITEMS"] = $arElements;

	$nav = new \Bitrix\Main\UI\PageNavigation("nav");
	$nav
		->allowAllRecords(true)
		->setPageSize($limit)
		->setRecordCount($allCount)
		->initFromUri()
	;
	$arResult["NAV_OBJECT"] = $nav;
	
	/* Ref ssilka usera */
	$refLink = (CMain::IsHTTPS()) ? "https://" : "http://";
	$refLink .= $_SERVER["HTTP_HOST"].'/?'."ref=".$USER->GetID();
	$arResult["REF_LINK"] = $refLink;
	/* Ref ssilka usera */
	
	/* Get partner coupon */
	$partnerCoupon = LBReferalsApi::GetPartnerCoupon($USER->GetID());
	$arResult["COUPON"] = $partnerCoupon;
	/* Get partner coupon */
	
	/* Proverka neobhodimosti pokaza ref ssilki i ref kuponov */
	$refLinkView = 'N';
	$refCouponView = 'N';
	$subscribeView = 'N';
	$refTabView = 'N';
	if(\COption::GetOptionString('logictim.balls', 'MODULE_VERSION', '4') < 4)
	{
		if(COption::GetOptionString("logictim.balls", "BONUS_REFERAL", 0) > 0 || COption::GetOptionString("logictim.balls", "REFERAL_SYSTEM_TYPE", 0) > 0)
			$refLinkView = 'Y';
		if(COption::GetOptionString("logictim.balls", "REFERAL_SYSTEM_TYPE", 0) > 0 && COption::GetOptionString("logictim.balls", "REFERAL_USE_COUPONS", 'N') == 'Y')
			$refCouponView = 'Y';
		if(COption::GetOptionString("logictim.balls", "LIVE_BONUS", 'N') == 'Y')
			$subscribeView = 'Y';
	}
	else
	{
		$subscribeView = 'Y';
		
		$profileParams = [
							"PROFILE_TYPE" => 'order_referal',
							"PARTNER" => array("PARTNER_ID" => $userId),
							"SITE_ID" => $arUser["LID"],
							//"LIMIT" => 100,
							"SORT_FIELD_1" => 'sort',
							"SORT_ORDER_1" => 'ASC',
							"IGNORE_COND_TYPES" => array('ALL')
						];
		$arProfilesOrderRef = \Logictim\Balls\Profiles::getProfiles($profileParams);
		$arProfilesOrderRef = end($arProfilesOrderRef);
		$arOptions = unserialize($arProfilesOrderRef["other_conditions"], ['allowed_classes' => false]);
		if(!empty($arProfilesOrderRef))
			$refTabView = 'Y';

		$profileParams = array(
								"PROFILE_TYPE" => 'reflink',
								"USER_GROUPS" => $arUser["USER_GROUPS"],
								"SITE_ID" => $arUser["LID"],
								"LIMIT" => 1,
								"SORT_FIELD_1" => 'sort',
								"SORT_ORDER_1" => 'DESC',
							);
		$arProfilesRefLinlk = \Logictim\Balls\Profiles::getProfiles($profileParams);

		if(!empty($arProfilesOrderRef) || !empty($arProfilesRefLinlk))
			$refLinkView = 'Y';
			
		if($refLinkView == 'Y' && COption::GetOptionString("logictim.balls", "REFERAL_USE_COUPONS", 'N') == 'Y')
			$refCouponView = 'Y';
			
		$profileParams = array(
								"PROFILE_TYPE" => 'exit_bonus',
								"PARTNER" => array("PARTNER_ID" => $userId),
								"USER_GROUPS" => $arUser["USER_GROUPS"],
								"SITE_ID" => $arUser["LID"],
								//"LIMIT" => 1,
								"SORT_FIELD_1" => 'sort',
								"SORT_ORDER_1" => 'DESC',
							);
		$arProfilesExitBonus = \Logictim\Balls\Profiles::getProfiles($profileParams);
		if(!empty($arProfilesExitBonus))
		{
			$arResult["EXIT_BONUS"]["CAN_EXIT"] = 'Y';
			$arProfileExitBonus = current($arProfilesExitBonus);
			$arProfileExitBonus["CONDITIONS"] = unserialize($arProfileExitBonus["other_conditions"], ['allowed_classes' => false]);
			$arResult["EXIT_BONUS"]["CONDITIONS"] = $arProfileExitBonus["CONDITIONS"];
		}
		
	}
	$arResult["VIEW_REF_LINK"] = $refLinkView;
	$arResult["VIEW_REF_COUPON"] = $refCouponView;
	// $arResult["VIEW_SUBSCRIBE"] = $subscribeView;
	$arResult["VIEW_SUBSCRIBE"] = "N";
	$arResult["VIEW_REFERAL_TAB"] = $refTabView;
	/* Proverka neobhodimosti pokaza ref ssilki i ref kuponov */
	
	/* Spisok zaprosov na vivod bonusov */
	if($arResult["EXIT_BONUS"]["CAN_EXIT"] == 'Y'):
		global $DB;
		$sort = 'ORDER BY id DESC';
		
		$arNavParams = array("nPageSize" => $arParams["PAGE_NAVIG_TEMP"]);
		$arNavigation = CDBResult::GetNavParams($arNavParams);
		$cData = $DB->Query('SELECT * FROM logictim_balls_exit_bonus WHERE user='.$userId.' '.$sort.';', false, $err_mess.__LINE__);
		if(!empty($arNavParams['nPageSize'])){
			$cData->NavStart($arNavParams['nPageSize'],false);
		}
		
		$arResult["EXIT_BONUS"]["NAV_STRING"] = $cData->GetPageNavStringEx($navComponentObject, "", $arParams["PAGE_NAVIG_TEMP"]);
		
		while($exitQuery = $cData->Fetch())
		{
			$exitQuery["DATE_INSERT_FORMAT"] = $DB->FormatDate($exitQuery["date_insert"], "YYYY-MM-DD HH:MI:SS", \CSite::GetDateFormat());
			$exitQuery["DATE_CLOSE_FORMAT"] = $DB->FormatDate($exitQuery["date_close"], "YYYY-MM-DD HH:MI:SS", \CSite::GetDateFormat());
			$arResult["EXIT_BONUS"]["ITEMS"][] = $exitQuery;
		}
		
		$arResult["EXIT_BONUS"]["STATUS"] = \Logictim\Balls\PayBonus\ExitBonus::Statuses();
	endif;
	/* Spisok zaprosov na vivod bonusov */

	if($refTabView == 'Y')
	{
		$arResult['REFERALS'] = LBReferalsApi::GetReferalsList($userId, (int)COption::GetOptionString("logictim.balls", "REFERAL_LEVELS", 1));
	}
	
endif;
	
$this->IncludeComponentTemplate();

?>