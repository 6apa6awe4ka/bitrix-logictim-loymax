
<div class="logictim_user_bonus">
	<span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_HAVE")?></span> 
	<span class="logictim_user_bonus-value"><?=\Logictim\Balls\Helpers::BonusNumberFormat($arResult["USER_BONUS"])?></span>
</div>

<? if ($arResult["VIEW_SUBSCRIBE"] == 'Y') {?>
	<div class="logictim_user_bonus">
		<span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_SUBSCRIBE_TEXT")?></span>
		<? if ($arResult["UF_LGB_SUBSCRIBE"] == 1) {
			$newUrl = $APPLICATION->GetCurPageParam("lgb_unsubscribe=Y", array('lgb_subscribe'));?>
			<span class="logictim_user_bonus-value"><?=GetMessage("LOGICTIM_BONUS_YES")?></span> | <a href="<?=$newUrl?>"><?=GetMessage("LOGICTIM_BONUS_UNSUBSCRIBE")?></a>
		<? } else {
			$newUrl = $APPLICATION->GetCurPageParam("lgb_subscribe=Y", array('lgb_unsubscribe'));?>
			<span class="logictim_user_bonus-value"><?=GetMessage("LOGICTIM_BONUS_NO")?></span> | <a href="<?=$newUrl?>"><?=GetMessage("LOGICTIM_BONUS_SUBSCRIBE")?></a>
		<? }?>
	</div>
<? }?>

<? if($arResult["VIEW_REF_LINK"] == 'Y' && $arResult["VIEW_REFERAL_TAB"] != 'Y') {?>
	<div class="logictim_user_bonus">
		<div class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_REF_LINK")?>:</div>
		<span class="ref_border-line logictim_user_bonus-value" id="REF_LINK"><?=$arResult["REF_LINK"]?></span> <span class="copy_link" onClick="copyLink('REF_LINK');"><?=GetMessage("LOGICTIM_BONUS_COPY")?></span>
		<div class="share_link">
			<span class="copy_link"><?=GetMessage("LOGICTIM_BONUS_REF_LINK_SHARE")?></span>
			<?$APPLICATION->IncludeComponent(
				"logictim:bonus.socials_ya",
				"",
				Array(
					"COMPOSITE_FRAME_MODE" => "A",
					"COMPOSITE_FRAME_TYPE" => "AUTO",
					"PAGE"=> '/',
					"SOCIALS" => $arParams['SOCIALS'] ? $arParams['SOCIALS'] : ["vkontakte","odnoklassniki","moimir","whatsapp","telegram"]
				)
			);?>
		</div>
	</div>
<? }?>


<? if (!empty($arResult["ITEMS"])) :?>
	<div class="logictim_bonus_exit_list"><?=GetMessage("LOGICTIM_BONUS_HISTORY")?></div>
	<div class="lb_table-wrap">
		<table class="lb_history">
			<thead>
				<tr class="logictim_table_header">
					<? foreach ($arParams["FIELDS"] as $field) :
						if ($field == 'ID') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_ID") . '</th>';
						if ($field == 'DATE') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_DATE") . '</th>';
						if ($field == 'NAME') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_TYPE") . '</th>';
						if ($field == 'OPERATION_SUM') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_SUM") . '</th>';
						if ($field == 'BALLANCE_BEFORE') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_BEFORE") . '</th>';
						if ($field == 'BALLANCE_AFTER') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_AFTER") . '</th>';
						if ($field == 'ADD_DETAIL') echo '<th>' . GetMessage("LOGICTIM_BONUS_FIELD_DETAIL") . '</th>';
					endforeach;?>
				</tr>
			</thead>

			<tbody>
				<? foreach ($arResult["ITEMS"] as $item) :?>
					<tr <? if ($item["IBLOCK_CODE"] == 'logictim_bonus_wait') {
								echo 'class="lb_wait"';
							}?>>
						<? foreach ($arParams["FIELDS"] as $field) :
							if ($field == 'ID') echo '<td data-label="' . GetMessage("LOGICTIM_BONUS_FIELD_ID") . '" align="center">' . $item["ID"] . '</td>';
							if ($field == 'DATE') {
								$date = $item["DATE_CREATE"];
								$arDate = ParseDateTime($date, FORMAT_DATETIME);
								$date = $arDate["DD"] . " " . ToLower(GetMessage("MONTH_" . intval($arDate["MM"]) . "_S")) . ", " . $arDate["YYYY"] . '<br />' . $arDate["HH"] . ':' . $arDate["MI"];
								echo '<td align="center" data-label="' . GetMessage("LOGICTIM_BONUS_FIELD_DATE") . '">' . $date . '</td>';
							}
							if ($field == 'NAME') {?>
								<td data-label="<?=GetMessage("LOGICTIM_BONUS_FIELD_TYPE")?>">
									<? if ($arParams["ORDER_LINK"] == 'Y' && $item["PROPS"]["ORDER_ID"]["VALUE"] != '') {?>
										<a href="<?=$arParams["ORDER_URL"] . 'detail/' . $item["PROPS"]["ORDER_ID"]["VALUE"]?>/"><?=$item["NAME"]?></a>
									<? } else {
										echo $item["NAME"];
									}

									if ($item["PROPS"]["LIVE_DATE"]["VALUE"] != '' && $item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] != 'END' && $item["IBLOCK_CODE"] != 'logictim_bonus_wait')
										echo '<br/>' . GetMessage("LOGICTIM_BONUS_ACTIVE_TO") . $item["PROPS"]["LIVE_DATE"]["VALUE"];
									if ($item["PROPS"]["BALLANCE"]["VALUE"] != '' && $item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] != 'END'  && $item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] != 'LIVE_END')
										echo '<br/><span class="logictim_plus">' . GetMessage("LOGICTIM_BONUS_HAVE_H") . $item["PROPS"]["BALLANCE"]["VALUE"] . '</span>';
									if ($item["PROPS"]["PAID"]["VALUE"] != '' && $item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] != 'END')
										echo '<br/><span class="logictim_plus">' . GetMessage("LOGICTIM_BONUS_PAID") . $item["PROPS"]["PAID"]["VALUE"] . '</span>';
									if ($item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] == 'LIVE_END')
										echo '<br/><span class="logictim_minus">' . GetMessage("LOGICTIM_BONUS_LIVE_END") . '</span>';
									if ($item["PROPS"]["LIVE_STATUS"]["VALUE_XML_ID"] == 'END')
										echo '<br/><span class="logictim_minus">' . GetMessage("LOGICTIM_BONUS_END") . '</span>';

									if ($item["IBLOCK_CODE"] == 'logictim_bonus_wait') {
										echo '<br/><span class="logictim_wait">' . GetMessage("LOGICTIM_BONUS_ACTIVE_WAIT") . '</span>';
										echo '<br/><span class="logictim_wait">' . GetMessage("LOGICTIM_BONUS_ACTIVE_FROM") . $item["PROPS"]["ACTIVATE_DATE"]["VALUE"] . '</span>';
									}?>
								</td>
							<? }

							if ($field == 'OPERATION_SUM') {?>
							<?php /*
								<td align="right" data-label="<?=GetMessage("LOGICTIM_BONUS_FIELD_SUM")?>">
									<? if ($item["PROPS"]["BALLANCE_BEFORE"]["VALUE"] > $item["PROPS"]["BALLANCE_AFTER"]["VALUE"])
										echo '<span class="logictim_minus">-' . \Logictim\Balls\Helpers::BonusNumberFormat($item["PROPS"]["OPERATION_SUM"]["VALUE"]) . '</span>';
									elseif ($item["PROPS"]["BALLANCE_BEFORE"]["VALUE"] < $item["PROPS"]["BALLANCE_AFTER"]["VALUE"])
										echo '<span class="logictim_plus">+' . \Logictim\Balls\Helpers::BonusNumberFormat($item["PROPS"]["OPERATION_SUM"]["VALUE"]) . '</span>';
									else
										echo '<span>' . \Logictim\Balls\Helpers::BonusNumberFormat($item["PROPS"]["OPERATION_SUM"]["VALUE"]) . '</span>';?>
								</td>
							*/ ?>
								<td align="right" data-label="<?=GetMessage("LOGICTIM_BONUS_FIELD_SUM")?>">
									<? if ($item["AMOUNT"] < 0)
										echo '<span class="logictim_minus">' . \Logictim\Balls\Helpers::BonusNumberFormat($item["AMOUNT"]) . '</span>';
									elseif ($item["AMOUNT"] > 0)
										echo '<span class="logictim_plus">+' . \Logictim\Balls\Helpers::BonusNumberFormat($item["AMOUNT"]) . '</span>';
									else
										echo '<span>' . \Logictim\Balls\Helpers::BonusNumberFormat($item["AMOUNT"]) . '</span>';?>
								</td>
							<? }

							if ($field == 'BALLANCE_BEFORE') {?>
								<td align="right" data-label="<?=GetMessage("LOGICTIM_BONUS_FIELD_BEFORE")?>">
									<? if ($item["PROPS"]["BALLANCE_BEFORE"]["VALUE"] != '') {
										echo \Logictim\Balls\Helpers::BonusNumberFormat($item["PROPS"]["BALLANCE_BEFORE"]["VALUE"]);
									} else {
										if ($item["IBLOCK_CODE"] != 'logictim_bonus_wait')
											echo '0';
									}?>
								</td>
						<? }
							if ($field == 'BALLANCE_AFTER') echo '<td align="right" data-label="' . GetMessage("LOGICTIM_BONUS_FIELD_AFTER") . '">' . \Logictim\Balls\Helpers::BonusNumberFormat($item["PROPS"]["BALLANCE_AFTER"]["VALUE"]) . '</td>';
							if ($field == 'ADD_DETAIL') {
								if ($item["PROPS"]["OPERATION_TYPE"]["VALUE_XML_ID"] == 'ADD_FROM_ORDER')
									echo '<td data-label="' . GetMessage("LOGICTIM_BONUS_FIELD_DETAIL") . '">' . $item["PROPS"]["ADD_DETAIL"]["VALUE"]["TEXT"] . '</td>';
								else
									echo '<td data-label="' . GetMessage("LOGICTIM_BONUS_FIELD_DETAIL") . '"></td>';
							}
						endforeach;?>
					</tr>
				<? endforeach;?>
			</tbody>

		</table>
	</div>
<? endif;?>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:main.pagenavigation",
    "modern",
    [
        "NAV_OBJECT" => $arResult['NAV_OBJECT'],
        "SEF_MODE" => "N",
	],
    false,
);
?>