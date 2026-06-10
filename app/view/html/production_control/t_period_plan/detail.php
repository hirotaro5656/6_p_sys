<form action="" method="post" class="">
	<h3 class="center">目標生産終了日：<?php echo html::dateFormat($this->vars["m"]->t_period_plan_h_seisan_shuryo_date, "Y年m月d日"); ?></h3>
	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width:  6%">
		<col style="width: 10%">
		<col style="width: 20%">
		<col style="width: 16%">
		<col style="width:  8%">
		<col style="width:  8%">
		<col style="width:  8%">
		<col style="width:  8%">
		<col style="width:  8%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th>受注No</th>
			<th>希望納期</th>
			<th colspan="2">商品名</th>
			<th>個数</th>
			<th>C/S</th>
			<th>片段サイズ</th>
			<th>片段生産枚数</th>
			<th>生産ブロック数</th>
			<th>生産コア数</th>
		</tr>
	</thead>
		<tbody>

<?php

		//rowspan用の数を取得。件数は多くないためループで回して必要な数を取得
		$noki_date = array();
		$_noki_date = "";
		$_noki_cnt = 1;
		foreach ($this->vars["list"] as $v) {
			//納期数の処理------------------------------------------------------------------
			//日付が変わった場合初期化
			if ($_noki_date != $v->t_order_d_kibo_noki_date) {
				$_noki_date = $v->t_order_d_kibo_noki_date;
				$_noki_cnt = 1;
			}
			//日付ごとの数を取得
			//$noki_date["日付"] = rowspan数
			$noki_date[$v->t_order_d_kibo_noki_date] = $_noki_cnt;
			$_noki_cnt++;
			//納期数の処理------------------------------------------------------------------
		}

		$cnt = 0;
		$cn = 0;
		foreach ($this->vars["list"] as $v) {
			$cnt++;

			$lnk = $this->baseUrl. "/order/maker_order_input/?a=input&t_order_h_id=". $v->t_order_d_h_id;

?>

		<tr <?php echo constant::$list_bg_color[$cn]; ?>>
			<td><a href="<?php echo $lnk; ?>" target="_blank"><span class="glyphicon glyphicon-file"></span> <?php echo html::e($v->t_order_d_h_id); ?></a></td>

<?php

			if ($cnt == 1) {

?>
			<td rowspan="<?php echo $noki_date[$v->t_order_d_kibo_noki_date]; ?>"><?php echo html::dateFormat($v->t_order_d_kibo_noki_date, "Y年m月d日"); ?></td>

<?php

			}

?>

			<td><?php echo html::e($v->m_product_nm); ?></td>
			<td><?php echo html::e($v->m_product_abbreviation); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_ps); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_cs); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_katadan_size); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_katadan_su); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_block_su); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_core_su); ?></td>
		</tr>

<?php

			//日付が切り替わった場合初期化
			if ($cnt == $noki_date[$v->t_order_d_kibo_noki_date]) {
				//日付の最終データ時に初期化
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

	<h3 class="center">各作業ごとの数量</h3>
	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width: 20%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width:  5%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th colspan="2">商品名</th>
			<th>個数</th>
			<th>C/S</th>
			<th>片段サイズ</th>
			<th>積層数</th>
			<th>片段生産枚数</th>
			<th>生産ブロック数</th>
			<th>生産コア数</th>
		</tr>
	</thead>
		<tbody>

<?php

		$katadan_su = array();
		$block_su = array();
		$core_su = array();

		$kikaku_nm = array();
		$_kikaku_cnt = 1;
		$_tmp = "";
		foreach ($this->vars["list_sagyo"] as $v) {
			$_kikaku_sekiso = $v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su;

			if ($_tmp != $_kikaku_sekiso) {
				$_tmp = $_kikaku_sekiso;
				$_kikaku_cnt = 1;
			}
			//作業場所ごとの合算数を取得
			//$変数_su["A485_28"] = 合算数
			$katadan_su[$_kikaku_sekiso] = $katadan_su[$_kikaku_sekiso] + $v->t_period_plan_d_katadan_su;
			$block_su[$_kikaku_sekiso] = $block_su[$_kikaku_sekiso] + $v->t_period_plan_d_block_su;
			$core_su[$_kikaku_sekiso] = $core_su[$_kikaku_sekiso] + $v->t_period_plan_d_core_su;

			//規格ごとの数を取得
			//$kikaku_nm["規格"] = rowspan数
			$kikaku_nm[$_kikaku_sekiso] = $_kikaku_cnt;
			$_kikaku_cnt++;
		}

		$cnt = 0;
		$cn = 0;
		foreach ($this->vars["list_sagyo"] as $v) {
			$_kikaku_sekiso = $v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su;
			$cnt++;

?>
		<tr <?php echo constant::$list_bg_color[$cn]; ?>>

			<td><?php echo html::e($v->m_product_nm); ?></td>
			<td><?php echo html::e($v->m_product_abbreviation); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_ps); ?></td>
			<td><?php echo html::e($v->t_period_plan_d_cs); ?></td>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>"><?php echo html::e($v->t_period_plan_d_katadan_size); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>"><?php echo html::e($v->m_product_standard_sekiso_su); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>"><?php echo html::e($katadan_su[$_kikaku_sekiso]); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>"><?php echo html::e($block_su[$_kikaku_sekiso]); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>"><?php echo html::e($core_su[$_kikaku_sekiso]); ?></td>

<?php

			}

?>

		</tr>

<?php

			//片段・積層が切り替わった場合初期化
			if ($cnt == $kikaku_nm[$_kikaku_sekiso]) {
				//片段・積層の最終データ時に初期化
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

	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width: 10%">
		<col style="">
	</colgroup>
		<tr>
			<th>週間作業計画表示内容</th>
			<td>
				<div class="col-sm-2">
					<input type="number" name="t_period_plan_h_weekly_work_plan_id" value="<?php echo html::e($this->vars["m"]->t_period_plan_h_weekly_work_plan_id); ?>" class="form-control period_plan_input">
				</div>
			</td>
		</tr>
		<tr>
			<th>備考</th>
			<td>
				<div>
					<textarea name="t_period_plan_h_note" rows="5" cols="80" class="form-control period_plan_input" style="ime-mode: active;"><?php echo html::e($this->vars["m"]->t_period_plan_h_note); ?></textarea>
				</div>
			</td>
		</tr>
	</table>

	<div class="form-actions">
		<button type="button" class="btn tojiru"><span class="glyphicon glyphicon-remove"></span>　閉　じ　る　</button>
		<input type="hidden" name="t_period_plan_h_id" value="<?php echo html::e($this->vars["m"]->t_period_plan_h_id); ?>">
		<input type="hidden" name="t_period_plan_h_udatetime" value="<?php echo html::e($this->vars["m"]->t_period_plan_h_udatetime); ?>">
		<input type="hidden" name="a" value="">
	</div>
</form>

<script>
$(function() {
	$(document).on("change", ".period_plan_input", function() {
		var t_period_plan_h_id = $("input[name='t_period_plan_h_id']").val();

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_t_period_plan"
			,dataType: "json"
			,data: {
				"t_period_plan_h_id" : t_period_plan_h_id,

				"t_period_plan_h_weekly_work_plan_id" : $("input[name='t_period_plan_h_weekly_work_plan_id']").val(),
				"t_period_plan_h_note" : $("textarea[name='t_period_plan_h_note']").val(),
				"a" : "aj_period_plan_input"
			}
			,success: function(data) {
			}
		});
	});
});
</script>
