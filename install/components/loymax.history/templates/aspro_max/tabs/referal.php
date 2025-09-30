<? if ($arResult["VIEW_REF_LINK"] == 'Y') {?>
	<div class="logictim_user_bonus">
		<div class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_REF_LINK")?>:</div>
		<span class="ref_border-line logictim_user_bonus-value" id="REF_LINK"><?=$arResult["REF_LINK"]?></span> <span class="copy_link" onClick="copyLink('REF_LINK');"><?=GetMessage("LOGICTIM_BONUS_COPY")?></span>
		<div class="share_link">
			<span class="share_link_title"><?=GetMessage("LOGICTIM_BONUS_REF_LINK_SHARE")?></span>
			<div class="share_link">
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
	</div>
<? }?>
<? if ($arResult["VIEW_REF_COUPON"] == 'Y') {
	?>

	<div class="logictim_user_bonus">
		<div class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_REFERALS_REF_COUPON")?>:</div>
		
		<? if(!empty($arResult["COUPON"])):?>
				<span class="ref_border-line logictim_user_bonus-value" id="partnet_coupon"><?=$arResult["COUPON"]?></span>
				<span class="copy_link" id="copy_link_coupon" onClick="copyLink('partnet_coupon');"><?=GetMessage("LOGICTIM_BONUS_COPY")?></span>
		<? else:?>
			
			<? if(COption::GetOptionString("logictim.balls", "REFERAL_COUPON_CAN_USER", 'N') == 'Y'):?>
				<span class="logictim_user_bonus-value enter_coupon_block" id="partnet_coupon">
					<input type="text" class="inputtext" id="enter_coupon_code" value="" placeholder="<?=GetMessage("LOGICTIM_BONUS_ENTER_COUPONE_CODE")?>" />
					<a href="#" class="btn btn-default" id="enter_coupon"><?=GetMessage("LOGICTIM_BONUS_ADD_COUPONE_CODE")?></a>
				</span>
			<? else:?>
				<span class="ref_border-line  logictim_user_bonus-value" id="partnet_coupon">
					<span class="generate_coupon" id="generate_coupon"><?=GetMessage("LOGICTIM_REFERALS_REF_COUPON_GENERATE")?></span>
				</span>
			<? endif;?>
			
			<span class="copy_link lt_hidden" id="copy_link_coupon" onClick="copyLink('partnet_coupon');"><?=GetMessage("LOGICTIM_BONUS_COPY")?></span>
			<div id="coupon_error"></div>
		<? endif;?>
	</div>
<?}?>

<? $maxLevels = (int)COption::GetOptionString("logictim.balls", "REFERAL_LEVELS", 1);?>
<div class="logictim_user_bonus">
	<? if($maxLevels == 1 || empty($arResult['REFERALS']['LIST'])):
		if(!empty($arResult['REFERALS']['LIST']))
			$count = count($arResult['REFERALS']['LIST']);
		else
			$count = 0;
	?>
		<span class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_REFERALS_COUNT")?></span> <span class="logictim_user_bonus-value"><?=$count;?></span>
	<? else:?>
		<div class="logictim_user_bonus-title"><?=GetMessage("LOGICTIM_BONUS_REFERALS_COUNT")?></div>
		<? foreach($arResult['REFERALS']['LEVEL_LIST'] as $level => $arLevel):
			if(!empty($arLevel))
				$count = count($arLevel);
			else
				$count = 0;
		?>
			<div><?=GetMessage("LOGICTIM_BONUS_REFERALS_REFERALS")?> <?=$level.GetMessage("LOGICTIM_BONUS_REFERALS_LEVEL")?> <span class="logictim_user_bonus-value"><?=count($arLevel);?></div>
		<? endforeach;?>
	<? endif;?>
</div>