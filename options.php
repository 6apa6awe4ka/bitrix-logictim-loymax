<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Config\Option;
use Saray\Loymax\Services\LoymaxPublicApi;
use Saray\Loymax\Services\LoymaxSystemApi;
use Saray\Loymax\Services\LoymaxSystemApi\Users\CardsService;
use Saray\Loymax\Services\LoymaxSystemApi\Users\UsersService;

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()->getContext()->getRequest();
$module_id = htmlspecialchars($request['mid'] != '' ? $request['mid'] : $request['id']);
Loader::includeModule($module_id);

global $APPLICATION;

$writeAccess = $APPLICATION->GetGroupRight($module_id) === 'W';
$readAccess = $writeAccess || ($APPLICATION->GetGroupRight($module_id) === 'R');

$domainOption = [
    'domain',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_DOMAIN'),
    '',
    ['text', 50],
    !$writeAccess,
];

$userOption = [
    'user',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_USER'),
    '',
    ['text', 50],
    !$writeAccess,
];

$passwordOption = [
    'password',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_PASSWORD'),
    '',
    ['password', 50],
    !$writeAccess,
];

$clientIdOption = [
    'clientId',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_CLIENT_ID'),
    '',
    ['text', 50],
    !$writeAccess,
];

$clientSecretOption = [
    'clientSecret',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_CLIENT_SECRET'),
    '',
    ['text', 50],
    !$writeAccess,
];

$callbackUrlOption = [
    'callbackUrl',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_CALLBACK_URL'),
    '',
    ['text', 50],
    !$writeAccess,
];

$testCardOption = [
    'testCard',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_TEST_CARD'),
    '',
    ['text', 50],
    !$writeAccess,
];

$orderPrefixOption = [
    'orderPrefix',
    Loc::getMessage('SARAY_LOYMAX_CONNECTION_ORDER_PREFIX'),
    '',
    ['text', 50],
    !$writeAccess,
];

$aTabs = array(
    [
        'DIV'     => 'edit1',
        'TAB'     => Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS'),
        'TITLE'   => Loc::getMessage('SARAY_LOYMAX_CONNECTION_SETTINGS'),
        'OPTIONS' => [
            $domainOption,
            $userOption,
            $passwordOption,
            $clientIdOption,
            $clientSecretOption,
            $callbackUrlOption,
            $testCardOption,
            $orderPrefixOption,
        ],
    ],
);

$tabControl = new CAdminTabControl(
    'tabControl',
    $aTabs
);

$tabControl->begin();
if ($readAccess):
?>
<form action="<?= $APPLICATION->getCurPage(); ?>?mid=<?=$module_id; ?>&lang=<?= LANGUAGE_ID; ?>" method="post">
    <?= bitrix_sessid_post(); ?>
    <?php
    foreach ($aTabs as $aTab) {
        if ($aTab['OPTIONS']) {
            $tabControl->beginNextTab();
            __AdmSettingsDrawList($module_id, $aTab['OPTIONS']);
        }
    }
    $tabControl->buttons();
    ?>
    <input
        type="submit"
        name="apply" 
        value="<?= Loc::GetMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_INPUT_APPLY'); ?>"
        class="adm-btn-save"
    <?php if (!$writeAccess): ?>
        disabled
    <?php endif ?>
    />
    <input
        type="submit"
        name="default"
        value="<?= Loc::GetMessage('SARAY_LOYMAX_CONNECTION_SETTINGS_INPUT_DEFAULT'); ?>"
    <?php if (!$writeAccess): ?>
        disabled
    <?php endif ?>
        />
</form>

<?php
endif;
$tabControl->end();

if ($request->isPost() && check_bitrix_sessid() && $writeAccess) {
    $systemValid = false;
    $publicValid = false;

    if ($request['apply']) {
        $domain = $request->getPost($domainOption[0]);
        $user = $request->getPost($userOption[0]);
        $password = $request->getPost($passwordOption[0]);
        $clientId = $request->getPost($clientIdOption[0]);
        $clientSecret = $request->getPost($clientSecretOption[0]);
        $callbackUrl = $request->getPost($callbackUrlOption[0]);
        $testCardNumber = $request->getPost($testCardOption[0]);
        $orderPrefix = $request->getPost($orderPrefixOption[0]);
        
        if ($orderPrefix) {
            $orderPrefix = trim($orderPrefix);
        }

        if (!$password) {
            $password = Option::get($module_id, $passwordOption[0]);
        }

        if (!$clientSecret) {
            $clientSecret = Option::get($module_id, $clientSecretOption[0]);
        }

        $loymaxSystemApi = new LoymaxSystemApi(
            $domain,
            'systemapi/v1.2',
            $user,
            $password,
        );

        try {
            $loymaxSystemApi->setAccess();
            $systemValid = true;
        } catch (\Exception) {}

        if ($testCardNumber) {
            $loymaxPublicApi = new LoymaxPublicApi(
                $domain,
                'publicapi/v1.2',
                $user,
                $password,
                $clientId,
                $clientSecret,
                $callbackUrl,
                null,
                new UsersService($loymaxSystemApi),
                new CardsService($loymaxSystemApi),
                $testCardNumber,
            );

            try {
                $loymaxPublicApi->setAccess();
                $publicValid = true;
            } catch (\Exception) {}
        }
    }

    if ($request['default']) {
        Option::set($module_id, $domainOption[0], '');
        Option::set($module_id, $userOption[0], '');
        Option::set($module_id, $passwordOption[0], '');
        Option::set($module_id, $clientIdOption[0], '');
        Option::set($module_id, $clientSecretOption[0], '');
        Option::set($module_id, $callbackUrlOption[0], '');
        Option::set($module_id, $orderPrefixOption[0], '');
    } else {
        if ($systemValid) {
            Option::set($module_id, $domainOption[0], $domain);
            Option::set($module_id, $userOption[0], $user);
            Option::set($module_id, $passwordOption[0], $password);
        }

        if ($publicValid) {
            Option::set($module_id, $clientIdOption[0], $clientId);
            Option::set($module_id, $clientSecretOption[0], $clientSecret);
            Option::set($module_id, $callbackUrlOption[0], $callbackUrl);
        }

        Option::set($module_id, $orderPrefixOption[0], $orderPrefix);
    }

    LocalRedirect($APPLICATION->getCurPage().'?mid='.$module_id.'&lang='.LANGUAGE_ID);
}