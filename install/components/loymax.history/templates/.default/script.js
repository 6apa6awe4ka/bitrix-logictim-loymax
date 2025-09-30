BX.ready(function () {

	BX.bind(BX("generate_coupon"), "click", function () {
		var data = new Object();
		data["ACTION"] = 'ADD_COUPON';
		BX.ajax({
			url: '/bitrix/components/logictim/bonus.history/ajax.php',
			method: 'POST',
			data: data,
			dataType: 'json',
			onsuccess: function (result) {
				if (result.COUPON && result.COUPON != '') {
					BX.adjust(BX('partnet_coupon'), { text: result.COUPON });
					BX.removeClass(BX('copy_link_coupon'), 'lt_hidden');
				}
				if (result.ERROR_TEXT && result.ERROR_TEXT != '') {
					BX.adjust(BX('coupon_error'), { text: result.ERROR_TEXT });
				}
			}
		});

	});

	BX.bind(BX("enter_coupon"), "click", function (event) {
		event.preventDefault();
		var data = new Object();
		data["ACTION"] = 'ENTER_COUPON';
		data["COUPON_CODE"] = BX('enter_coupon_code').value;
		BX.ajax({
			url: '/bitrix/components/logictim/bonus.history/ajax.php',
			method: 'POST',
			data: data,
			dataType: 'json',
			onsuccess: function (result) {
				if (result.COUPON && result.COUPON != '') {
					BX.adjust(BX('partnet_coupon'), { text: result.COUPON });
					BX.removeClass(BX('copy_link_coupon'), 'lt_hidden');
					BX.addClass(BX('partnet_coupon'), 'ref_border-line');
					BX.adjust(BX('coupon_error'), { text: '' });
					BX.removeClass(BX('partnet_coupon'), 'enter_coupon_block');
				}
				if (result.ERROR_TEXT && result.ERROR_TEXT != '') {
					BX.adjust(BX('coupon_error'), { text: result.ERROR_TEXT });
				}
			}
		});
	});

	BX.bind(BX("exit_bonus_link"), "click", function () {
		var data = new Object();
		data["ACTION"] = 'EXIT_BONUS';
		data["SUM"] = BX("exit_bonus_input").value;
		
		if(BX("exit_bonus_input").value > 0)
			var ok = 'ok';
		else
		{
			BX.addClass(BX('exit_bonus_input'), 'error');
			return;
		}
		
		if (document.querySelector('input[name="rekvizit_type"]:checked')) {
			var rekvizit_type = document.querySelector('input[name="rekvizit_type"]:checked').value;
			data["REKVIZIT_TYPE"] = rekvizit_type;

			if(rekvizit_type == 'phone') {
				data["REKVIZIT_PHONE"] = BX("phone_phone").value;
				data["REKVIZIT_BANK"] = BX("phone_bank").value;
				
				if(checkField('phone_phone') == 'error' || checkField('phone_bank') == 'error')
					return;
			}
			if(rekvizit_type == 'card') {
				data["REKVIZIT_CARD"] = BX("card_card").value;
				if(checkField('card_card') == 'error')
					return;
			}
			if(rekvizit_type == 'bill') {
				data["REKVIZIT_NAME"] = BX("bill_name").value;
				data["REKVIZIT_BILL"] = BX("bill_bill").value;
				data["REKVIZIT_BANK"] = BX("bill_bank").value;
				data["REKVIZIT_BIK"] = BX("bill_bik").value;
				data["REKVIZIT_KOR"] = BX("bill_kor").value;
				
				if(checkField('bill_name') == 'error' || checkField('bill_bill') == 'error' || checkField('bill_bank') == 'error' || checkField('bill_bik') == 'error' || checkField('bill_bik') == 'bill_kor')
					return;
			}
		}

		BX.ajax({
			url: '/bitrix/components/logictim/bonus.history/ajax.php',
			method: 'POST',
			data: data,
			dataType: 'json',
			onsuccess: function (result) {
				if (result.RESULT.RESULT && result.RESULT.RESULT != '') {
					if (result.RESULT.RESULT == 'OK')
						var class_name = 'send_ok';
					else
						var class_name = 'send_error';

					BX.adjust(BX('exit_bonus_result'), { props: { className: class_name }, html: result.RESULT.RESULT_TEXT });
				}
				//console.log(result);
			}
		});

	});
	
	function checkField(fieldId)
	{
		if(BX.hasClass(BX(fieldId), 'required'))
		{
			var val = BX(fieldId).value;
			if(fieldId == 'phone_phone')
			{
				BX.removeClass(BX(fieldId), 'error');
				var phoneVal = val.replace(/[^\d]/g,"").trim();
				if(phoneVal.length != 11)
				{
					BX.addClass(BX(fieldId), 'error');
					if(logictim_bonus_lk_js && logictim_bonus_lk_js.LANG.PHONE_PLACEHOLDER_ERROR && !BX(fieldId+'_error'))
					{
						var error_field = BX.create('div', {'attrs':{'id': fieldId+'_error', 'className':'error_comment'}, text: logictim_bonus_lk_js.LANG.PHONE_PLACEHOLDER_ERROR});
						BX.insertAfter(error_field, BX(fieldId));
					}
					return 'error';
				}
				else
				{
					if(BX(fieldId+'_error'))
						BX.remove(BX(fieldId+'_error'));
				}
			}
			else
			{
				if(val.length < 3)
				{
					BX.addClass(BX(fieldId), 'error');
					if(logictim_bonus_lk_js && logictim_bonus_lk_js.LANG.FILL_FIELD && !BX(fieldId+'_error'))
					{
						var error_field = BX.create('div', {'attrs':{'id': fieldId+'_error', 'className':'error_comment'}, text: logictim_bonus_lk_js.LANG.FILL_FIELD});
						BX.insertAfter(error_field, BX(fieldId));
					}
					return 'error';
				}
				else
				{
					if(BX(fieldId+'_error'))
						BX.remove(BX(fieldId+'_error'));
				}
			}
		}
		
	}
	if(BX('phone_phone'))
	{
		new BX.PhoneNumber.Input({
			node: BX('phone_phone'),
			forceLeadingPlus: true,
			flagNode: BX('flag_phone_phone'),
			flagSize: 16,
			defaultCountry: 'ru',
			onChange: function (e) { }
		});
	}
	BX.bind(BX("exit_bonus_input"), "change", function () {
		if (BX("exit_bonus_convert") && BX("exit_bonus_convert_round") && BX("exit_bonus_itog")) {
			var coef = BX("exit_bonus_convert").value;
			var round = BX("exit_bonus_convert_round").value;
			var bonus = BX("exit_bonus_input").value;
			var itog = bonus * coef;
			var itog = itog.toFixed(round);
			BX.adjust(BX('exit_bonus_itog'), { attrs: { value: itog } });
		}
	});

	// select rekvizit types
	const exitMethodsRadios = document.querySelectorAll('.rekvizits_block__method input');
	const exitMethodsBlocks = document.querySelectorAll('.rekvizits_block__item');

	exitMethodsRadios.forEach(radio => {
		radio.addEventListener('change', () => {
			exitMethodsBlocks.forEach(block => {
				block.classList.remove('active');
			})
			const needBlock = document.querySelector(`.rekvizits_block__item[data-method="${radio.value}"]`);
			needBlock.classList.add('active');
		})
	})
});

function copyLink(id) {
	var copyBlock = document.getElementById(id);
	var copyText = document.getElementById(id).textContent;
	var temp = BX.create('input', {'attrs':{'value':copyText}, 'style':{opacity:0, height:'0px', with:'0px'}});;
    copyBlock.append(temp);
	temp.select();
	document.execCommand("copy");
	temp.remove();
	
	if(logictim_bonus_lk_js)
	{
		var langText = id+'_IS_COPY';
		if(logictim_bonus_lk_js.LANG[langText])
			alert(logictim_bonus_lk_js.LANG[langText]);
	}
	
}


