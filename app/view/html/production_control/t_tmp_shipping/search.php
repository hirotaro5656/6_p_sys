<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-4">
						<div class="form-inline">
							<label>納品日</label><br>
							<input type="text" name="t_tmp_shipping_h_delivery_date_from" value="<?php echo html::e($this->request["t_tmp_shipping_h_delivery_date_from"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;">～
							<input type="text" name="t_tmp_shipping_h_delivery_date_to" value="<?php echo html::e($this->request["t_tmp_shipping_h_delivery_date_to"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;">
						</div>
					</div>
					<div class="col-sm-2">
						<label>メーカー</label>
						<select name="t_tmp_shipping_h_client_id" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_client_list_pulldown"], $this->request["t_tmp_shipping_h_client_id"]); ?>
						</select>
					</div>
					<div class="col-sm-2">
						<label>出荷状況</label>
						<select name="t_tmp_shipping_h_status" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["t_tmp_shipping_h_status_pulldown"], $this->request["t_tmp_shipping_h_status"]); ?>
						</select>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-sm-6 form-inline">
						表示件数 <input type="text" name="limit" value="<?php echo html::e($this->request["limit"]); ?>" class="form-control num" style="width:5em; ime-mode: disabled;" maxlength="4">
					</div>
					<div class="col-sm-6 text-right">
						<button type="button" onclick="clearSearchForm();" class="btn btn-default">条件クリア</button>
						<button type="submit" class="btn btn-primary fat-btn" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="search">
					</div>
				</div>
			</div>
		</div>
	</form>
</div>
<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>

<div class="cResultList">

	<?php echo html::pageInfo($this->vars["m"]); ?>
	<?php echo html::pager($this->vars["m"], $this->request); ?>

	<table class="table table-bordered">
		<colgroup>
			<col style="width:  7%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 25%;" />
			<col style="width:  7%;" />
			<col style="width:  7%;" />
			<col style="width:  7%;" />
			<col style="width:  7%;" />
			<col style="width: 17%;" />
			<col style="" />
		</colgroup>
		<thead>
			<tr>
				<th class="center">&nbsp;</th>
				<th class="center">メーカー</th>
				<th class="center">納品日</th>
				<th class="center">商品名</th>
				<th class="center">PS数</th>
				<th class="center">単価</th>
				<th class="center">合計単価</th>
				<th class="center">C/S</th>
				<th class="center">備考</th>
				<th class="center">&nbsp;</th>
			</tr>
		</thead>
		<tbody>

<?php

		//サマリされた結果に対しカウント数を持っていないので、t_tmp_shipping_h_id毎に取得
		$_d_cnt = array();
		foreach ($this->vars["list"] as $v) {
			$_d_cnt[$v->t_tmp_shipping_h_id] = $_d_cnt[$v->t_tmp_shipping_h_id] + 1;
		}

		$cnt = 0;
		$cn = 0;

		foreach ($this->vars["list"] as $v) {
			$cnt++;

			$d_cnt = $_d_cnt[$v->t_tmp_shipping_h_id];

?>
		<tr <?php echo constant::$list_bg_color[$cn]; ?>>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $d_cnt; ?>"><div id="a_<?php echo $v->t_tmp_shipping_h_id; ?>"><a href="?a=input&t_tmp_shipping_h_id=<?php echo $v->t_tmp_shipping_h_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> 詳細</a></div></td>
			<td rowspan="<?php echo $d_cnt; ?>"><?php echo html::e($this->vars["m_client_list_pulldown"][$v->t_tmp_shipping_h_client_id]); ?></td>
			<td rowspan="<?php echo $d_cnt; ?>"><?php echo html::dateFormat($v->t_tmp_shipping_h_delivery_date, "Y年m月d日"); ?></td>

<?php

			}

?>

			<td><?php echo html::e($v->m_product_abbreviation); ?></td>
			<td class="right"><?php echo number_format($v->t_tmp_shipping_d_cs * $v->m_product_iri_su); ?> ps</td>
			<td class="right"><?php echo number_format($v->m_product_unit_price, 2); ?> 円</td>
			<td class="right"><?php echo number_format($v->t_tmp_shipping_d_cs * $v->m_product_iri_su * $v->m_product_unit_price); ?> 円</td>
			<td class="right"><?php echo number_format($v->t_tmp_shipping_d_cs); ?> c/s</td>
			<td><?php echo nl2br(html::e($v->t_tmp_shipping_d_note)) ?></td>

<?php

			if ($cnt == 1) {

?>

			<td class="right" rowspan="<?php echo $d_cnt; ?>" style="vertical-align: middle;">

<?php

				if ($v->t_tmp_shipping_h_status) {

?>

				<button type="button" class="btn btn-info" disabled="disabled"><span class="glyphicon glyphicon-wrench"></span>　確定済　</button>

<?php

				} else {

?>

				<button type="button" id="kakutei_<?php echo $v->t_tmp_shipping_h_id; ?>" class="btn btn-success btn_kakutei" hid="<?php echo $v->t_tmp_shipping_h_id; ?>"><span class="glyphicon glyphicon-wrench"></span>　確　定　</button>

<?php

				}

?>

			</td>

<?php

			}

?>

		</tr>

<?php

			//生産商品が切り替わった場合初期化
			if ($cnt == $d_cnt) {
				//明細の最終データ時に初期化
				$cnt = 0;

				//注文ごとのtrの色も変える
				if ($cn) {
					$cn = 0;
				} else {
					$cn = 1;
				}
			}
		}

?>

		</tbody>
	</table>
</div>

<?php

	} else {
		echo "<p>対象はありません。</p>";
	}

?>

<script>
$(function(){
	$(document).on("click", ".btn_kakutei", function() {
		var hid = $(this).attr("hid");
		var kakutei = "kakutei_" + hid;
		var a = "a_" + hid;

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_t_tmp_shipping"
			,dataType: "json"
			,data: {
				"t_tmp_shipping_h_id" : hid,
				"t_product_shipping_history_ruser" : <?php echo $this->user->m_user_id; ?>,
				"a" : "aj_shipping_kakutei"
			}
			,success: function(data) {
				//エラーがあった場合はメッセージを表示
				if (data.errors.length > 0) {
					alert(data.errors.join("\n"));
				} else {
					alert("確定しました。");

					//確定ボタンの属性を変更する
					$("#" + kakutei).removeClass("btn-success");
					$("#" + kakutei).addClass("btn-info");

					//確定ボタンのテキストを変更する
					$("#" + kakutei).text("");
					$("#" + kakutei).append('<span class="glyphicon glyphicon-wrench"></span>');
					$("#" + kakutei).append("　確定済　");

					//確定ボタンを非活性にする
					$("#" + kakutei).prop("disabled", true);
				}
			}
		});
	});
});
</script>
