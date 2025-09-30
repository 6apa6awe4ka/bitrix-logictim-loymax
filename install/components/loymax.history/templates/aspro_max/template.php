<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();?>
<?
$arResult['JS']["LANG"] = [
							'REF_LINK_IS_COPY' => GetMessage("LOGICTIM_BONUS_REF_LINK_IS_COPY"),
							'partnet_coupon_IS_COPY' => GetMessage('LOGICTIM_BONUS_partnet_coupon_IS_COPY'),
							'PHONE_PLACEHOLDER_ERROR' => GetMessage('LOGICTIM_BONUS_PHONE_PLACEHOLDER_ERROR'),
							'FILL_FIELD' => GetMessage('LOGICTIM_BONUS_FILL_FIELD')
						];
?>

<div class="lb_tabs">
	<input id="tab1" type="radio" name="tabs" checked>
	<label for="tab1" title="<?=GetMessage("LOGICTIM_BONUS_OPERATIONS_LIST")?>"><?=GetMessage("LOGICTIM_BONUS_OPERATIONS_LIST")?></label>

	<? if($arResult["VIEW_REFERAL_TAB"] == 'Y') {?>
		<input id="tab3" type="radio" name="tabs">
		<label for="tab3" title="<?=GetMessage("LOGICTIM_BONUS_REFERAL_SYSTEM")?>"><?=GetMessage("LOGICTIM_BONUS_REFERAL_SYSTEM")?></label>
	<? }?>
	<? if ($arResult["EXIT_BONUS"]["CAN_EXIT"] == 'Y') {?>
		<input id="tab2" type="radio" name="tabs">
		<label for="tab2" title="<?=GetMessage("LOGICTIM_BONUS_OPERATIONS_EXIT")?>"><?=GetMessage("LOGICTIM_BONUS_OPERATIONS_EXIT")?></label>
	<? }?>

	<section id="content-tab1">
		<? include_once('tabs/history.php');?>
	</section>
	
	<? if($arResult["VIEW_REFERAL_TAB"] == 'Y') {?>
		<section id="content-tab3">
			<? include_once('tabs/referal.php');?>
		</section>
	<? }?>

	<? if($arResult["EXIT_BONUS"]["CAN_EXIT"] == 'Y') {
		CJSCore::Init(array('phone_number'));?>
		<section id="content-tab2">
			<? include_once('tabs/exit_bonus.php');?>
		</section>
	<? }?>
</div>

<script>
		var logictim_bonus_lk_js = <?=CUtil::PhpToJSObject($arResult["JS"], false, true)?>;
</script>
