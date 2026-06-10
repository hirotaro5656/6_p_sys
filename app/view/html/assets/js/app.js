/**
 * lib
 */
var baseUrl = document.getElementById("js-appjs").src.replace(/\/assets\/js\/app\.js/, '');

function clearSearchForm()
{
	var $f = $("#searchConditions");
	var $i = $("input", $f), $s = $("select", $f);

	$i.filter('[type="text"]').not('[name="limit"]').val('');
	$i.filter('[type="hidden"]').not('[name="limit"], [name="a"]').val('');
	$i.filter('[type="checkbox"]').removeAttr('checked');
	$i.filter('[type="radio"]').removeAttr('checked');
	$("textarea", $f).val('');
	$s.each(function(){this.selectedIndex = 0;});
	$('select[multiple="multiple"]').each(function(){this.selectedIndex = -1;})

	$f.each(function(){
		var f = this;
//		if (f.limit) f.limit.value = "";
		if (f.order) f.order.value = "";
		if (f.search_page) f.search_page.value = "";
	});
}

//onload
$(function($){
	//年月日datepicker
	var d_op = {
			closeText: "閉じる",
			prevText: "&#x3c;前",
			nextText: "次&#x3e;",
			currentText: "今日",
			monthNames: ["1月","2月","3月","4月","5月","6月","7月","8月","9月","10月","11月","12月"],
			monthNamesShort: ["1月","2月","3月","4月","5月","6月","7月","8月","9月","10月","11月","12月"],
			dayNames: ["日曜日","月曜日","火曜日","水曜日","木曜日","金曜日","土曜日"],
			dayNamesShort: ["日","月","火","水","木","金","土"],
			dayNamesMin: ["日","月","火","水","木","金","土"],
			weekHeader: "週",
			dateFormat: "yy-mm-dd",
			firstDay: 0,
			isRTL: false,
			showMonthAfterYear: true,
			yearSuffix: "年"};
	$(".lcCalendar").datepicker(d_op).attr("placeholder", "____-__-__");

	//年月datepicker
	var y_op = {
		closeText: '閉じる',
		prevText: '&#x3c;前',
		nextText: '次&#x3e;',
		currentText: '今日',
		monthNames: ['1月','2月','3月','4月','5月','6月','7月','8月','9月','10月','11月','12月'],
		monthNamesShort: ['1月','2月','3月','4月','5月','6月','7月','8月','9月','10月','11月','12月'],
		dateFormat: 'yy-mm',
		yearSuffix: '年'
	};
	$('.ympicker').ympicker(y_op).attr("placeholder", "____-__");

//	//maskedinput
//	$(".lcCalendar").mask("9999-99-99");
//	$(".lcYubin_no").mask("9999999");
//	$(".lcYubin_no").attr("placeholder", "_______");
//
//	//ぱかぱか系（aやbuttonに使わなければ return false はなくてよい）
//	$(".js-toggle").on("click", function(){$($(this).data("target")).toggle(400);});
});

//ボタンを押すと切り替わる
$(document).on("click", ".fat-btn", function() {
	var btn = $(this);
	btn.button("loading");
});

//画面クローズ
$(document).on("click", ".tojiru", function () {
	window.close();
	return false;
});

//画面リロード
$(document).on("click", ".reload", function () {
	window.location.reload();
});
