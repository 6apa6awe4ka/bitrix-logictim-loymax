<?
$minExitBonus = $arResult["EXIT_BONUS"]["CONDITIONS"]["MIN_EXIT_BONUS"] > 0 ? $arResult["EXIT_BONUS"]["CONDITIONS"]["MIN_EXIT_BONUS"] : 0;
$maxExitBonus = $arResult["EXIT_BONUS"]["CONDITIONS"]["MAX_EXIT_BONUS"] > 0 ? $arResult["EXIT_BONUS"]["CONDITIONS"]["MAX_EXIT_BONUS"] : $arResult["USER_BONUS"];
if ($maxExitBonus > $arResult["USER_BONUS"])
	$maxExitBonus = $arResult["USER_BONUS"];
if(isset($arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS']) && !empty($arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS']))
	$showRekvizits = 'Y';
else
	$showRekvizits = 'N';?>
<div class="logictim_user_bonus">
	<span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_HAVE")?></span> <span class="logictim_user_bonus-value"><?=\Logictim\Balls\Helpers::BonusNumberFormat($arResult["USER_BONUS"])?></span></div>
<? if ($minExitBonus > 0) {?>
	<div class="logictim_user_bonus"><span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_MIN_EXIT")?>:</span> <span class="logictim_user_bonus-value"><?=\Logictim\Balls\Helpers::BonusNumberFormat($minExitBonus)?></span></div>
<? }?>
<? if ($arResult["USER_BONUS"] != $maxExitBonus) {?>
	<div class="logictim_user_bonus"><span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_MAX_EXIT")?>:</span> <span class="logictim_user_bonus-value"><?=\Logictim\Balls\Helpers::BonusNumberFormat($maxExitBonus)?></span></div>
<? }?>

<?=GetMessage("LOGICTIM_BONUS_EXIT_LABEL")?>

<? if(isset($arResult['EXIT_BONUS']['CONDITIONS']['CONVERT_BONUS']) && $arResult['EXIT_BONUS']['CONDITIONS']['CONVERT_BONUS'] != 1) :?>
	<div class="exit_block">
		<div class="input_exit_block">
			<label for="exit_bonus_input"><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_KOEF_BONUS")?></label>
			<input type="number" id="exit_bonus_input" class="exit_bonus_input" min="<?=$minExitBonus?>" max="<?=$maxExitBonus?>" value="" />
		</div>
		<div class="input_exit_block coef">
			<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_KOEF")?></label>
			<div>x <?=$arResult['EXIT_BONUS']['CONDITIONS']['CONVERT_BONUS']?></div>
			<input type="hidden" id="exit_bonus_convert" value="<?=$arResult['EXIT_BONUS']['CONDITIONS']['CONVERT_BONUS']?>">
			<input type="hidden" id="exit_bonus_convert_round" value="<?=$arResult['EXIT_BONUS']['CONDITIONS']['PAYMENT_ROUND']?>">
		</div>
		<div class="input_exit_block">
			<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_KOEF_ITOG")?></label>
			<input type="number" id="exit_bonus_itog" disabled value="" class="exit_bonus_input">
		</div>
		<? if($showRekvizits == 'N') {?>
		<div class="input_exit_block button_exit">
			<a href="#" onclick="return false;" id="exit_bonus_link" class="exit_link"><?=GetMessage("LOGICTIM_BONUS_EXIT_LINK")?></a>
		</div>
		<? }?>
	</div>
<? else :?>
	<div class="lt_flex_row">
		<span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_EXIT_SUM")?></span>
		<input type="number" id="exit_bonus_input" class="exit_bonus_input" min="<?=$minExitBonus?>" max="<?=$maxExitBonus?>" value="<?=$maxExitBonus?>" />
		<? if($showRekvizits == 'N') {?>
		<a href="#" onclick="return false;" id="exit_bonus_link" class="exit_link"><?=GetMessage("LOGICTIM_BONUS_EXIT_LINK")?></a>
		<? }?>
	</div>
<? endif;?>

<? if($showRekvizits == 'Y'):?>
	<div class="logictim_bonus_exit_list"><?=GetMessage("LOGICTIM_BONUS_REKVIZITS")?></div>

	<? /*Esli net rekvizitov bamka, to porajem v stroku*/ $tabType = 'Y';?>
	<? if(!in_array('BILL', $arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS']) && $tabType != 'Y'):?>
	<div class="rekvizits_block-row">
		<? $i = 0;
		foreach ($arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS'] as $rekvizitType):
			$i++;
			$checked = ($i == 1 ? 'checked' : '');
		?>

			<? if ($rekvizitType == 'PHONE') :?>
				<div class="rekvizits_block-row__method">
					<input type="radio" name="rekvizit_type" value="phone" <?=$checked?>>
					<div class="rekvizits_block-row__method__fields">
						<div class="rekvizits_block-row__method__field">
							<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BY_PHONE")?></label>
							<input type="text" id="phone_phone" name="phone_phone" placeholder="+7 495 111-22-33" class="required">
						</div>
						<div class="rekvizits_block-row__method__field">
							<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BANK")?></label>
							<input type="text" id="phone_bank" name="phone_bank" class="required">
						</div>
					</div>
				</div>
			<? endif;?>

			<? if ($rekvizitType == 'CARD') :?>
				<div class="rekvizits_block-row__method">
					<input type="radio" name="rekvizit_type" value="card" <?=$checked?>>
					<div class="rekvizits_block-row__method__field">
						<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BY_CARD")?></label>
						<input type="text" id="card_card" name="card_card" class="required">
					</div>
				</div>
			<? endif;?>
		<? endforeach;?>

		<a href="#" onclick="return false;" id="exit_bonus_link" class="exit_link"><?=GetMessage("LOGICTIM_BONUS_EXIT_LINK")?></a>
	</div>
	<? /*Esli net rekvizitov bamka, to porajem v stroku*/?>
	<? else:?>

	<div class="rekvizits_block">
		<div class="rekvizits_block__methods">
			<? $i = 0;
			foreach ($arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS'] as $rekvizitType):
				$i++;
				$checked = ($i == 1 ? 'checked' : '');
			?>
				<? if ($rekvizitType == 'PHONE') :?>
					<label class="rekvizits_block__method">
						<input type="radio" name="rekvizit_type" value="phone" <?=$checked?>>
						<span><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BY_PHONE")?></span>
					</label>
				<? endif;?>
				<? if ($rekvizitType == 'CARD') :?>
					<label class="rekvizits_block__method">
						<input type="radio" name="rekvizit_type" value="card" <?=$checked?>>
						<span><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BY_CARD")?></span>
					</label>
				<? endif;?>
				<? if ($rekvizitType == 'BILL') :?>
					<label class="rekvizits_block__method">
						<input type="radio" name="rekvizit_type" value="bill" <?=$checked?>>
						<span><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BY_BILL")?></span>
					</label>
				<? endif;?>
			<? endforeach;?>
		</div>

		<div class="rekvizits_block__wrapper">
			<? $i = 0;
			foreach($arResult['EXIT_BONUS']['CONDITIONS']['TYPE_REKVIZITS'] as $rekvizitType):
				$i++;
				$active = ($i == 1 ? 'active' : '');
			?>
				<? if ($rekvizitType == 'PHONE') :?>
					<div class="rekvizits_block__item <?=$active?>" data-method="phone">
						<div class="rekvizits_block__item__fields">
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_PHONE")?></label>
								<input type="text" id="phone_phone" name="phone_phone" placeholder="+7 495 111-22-33" class="required">
							</div>
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BANK")?></label>
								<input type="text" id="phone_bank" name="phone_bank" class="required">
							</div>
						</div>
					</div>
				<? endif;?>
				<? if ($rekvizitType == 'CARD') :?>
					<div class="rekvizits_block__item <?=$active?>" data-method="card">
						<div class="rekvizits_block__item__fields">
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_CARD")?></label>
								<input type="text" id="card_card" name="card_card" class="required">
							</div>
						</div>
					</div>
				<? endif;?>
				<? if ($rekvizitType == 'BILL') :?>
					<div class="rekvizits_block__item <?=$active?>" data-method="bill">
						<!-- <div class="rekvizits_block__item__title">?? ????</div> -->
						<div class="rekvizits_block__item__fields">
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_TAKER")?></label>
								<input type="text" id="bill_name" name="bill_name" class="required">
							</div>
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BILL")?></label>
								<input type="text" id="bill_bill" name="bill_bill" class="required">
							</div>
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BANK")?></label>
								<input type="text" id="bill_bank" name="bill_bank" class="required">
							</div>
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_BIK")?></label>
								<input type="text" id="bill_bik" name="bill_bik" class="required">
							</div>
							<div class="rekvizits_block__item__field">
								<label><?=GetMessage("LOGICTIM_BONUS_REKVIZITS_KOR")?></label>
								<input type="text" id="bill_kor" name="bill_kor" class="required">
							</div>
						</div>
					</div>
				<? endif;?>
			<? endforeach;?>
		</div>

		<a href="#" onclick="return false;" id="exit_bonus_link" class="exit_link btn btn-default has-ripple"><?=GetMessage("LOGICTIM_BONUS_EXIT_LINK")?></a>

	</div>
	<? endif;?>


<? endif;?>

<div id="exit_bonus_result"></div>

<? if(!empty($arResult["EXIT_BONUS"]["ITEMS"])):?>
<div class="logictim_bonus_exit_list"><?=GetMessage("LOGICTIM_BONUS_OPERATIONS_EXIT_HISTORY")?></div>
<div class="table-wrap">
	<table class="lb_history">
		<thead>
			<tr>
				<th>ID</th>
				<th><?=GetMessage("LOGICTIM_BONUS_DATE_INSERT")?></th>
				<th><?=GetMessage("LOGICTIM_BONUS_EXIT_SUM")?></th>
				<th><?=GetMessage("LOGICTIM_BONUS_EXIT_NAME")?></th>
				<th><?=GetMessage("LOGICTIM_BONUS_EXIT_STATUS")?></th>
				<th><?=GetMessage("LOGICTIM_BONUS_DATE_CLOSE")?></th>
				<th><?=GetMessage("LOGICTIM_BONUS_EXIT_COMMENT_ADMIN")?></th>
			</tr>
		</thead>
		<tbody>
			<? foreach ($arResult["EXIT_BONUS"]["ITEMS"] as $exitQuery) :?>
				<tr>
					<td data-label="ID"><?=$exitQuery["id"]?></td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_DATE_INSERT")?>"><?=$exitQuery["DATE_INSERT_FORMAT"]?></td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_EXIT_SUM")?>">
						<?
						if (isset($exitQuery['sum_money']) && $exitQuery['sum_money'] > 0 && $exitQuery['sum_money'] != $exitQuery['sum']) {
							\CModule::IncludeModule("sale");
							$defaultCurrency = COption::GetOptionString("sale", "default_currency", "RUB");
							echo $exitQuery["sum"] . '<br><span class="exit_money_info">(' . CurrencyFormat($exitQuery['sum_money'], $defaultCurrency) . ')</span>';
						} else
							echo $exitQuery["sum"];?>
					</td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_EXIT_NAME")?>"><?=$exitQuery["name"]?></td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_EXIT_STATUS")?>"><?=$arResult["EXIT_BONUS"]["STATUS"][$exitQuery["status"]]?></td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_DATE_CLOSE")?>"><?=$exitQuery["DATE_CLOSE_FORMAT"]?></td>
					<td data-label="<?=GetMessage("LOGICTIM_BONUS_EXIT_COMMENT_ADMIN")?>"><?=nl2br($exitQuery["comment_admin"])?></td>
				</tr>
			<? endforeach;?>
		</tbody>
	</table>
</div>
<? echo $arResult["EXIT_BONUS"]["NAV_STRING"];?>
<? endif;?>
			