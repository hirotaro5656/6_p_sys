<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 計画データ一覧</a></li>
	<li><a href="?a=create"><span class="glyphicon glyphicon-plus"></span> 期間計画データ作成</a></li>
	<li><a href="?a=printing"><span class="glyphicon glyphicon-print"></span> 期間計画データ印刷</a></li>
</ul>

<form id="searchConditions" action="" method="get">
	<div class="panel-body">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-4">
						<div class="form-inline">
							<label>目標生産予定日</label><br>
							<input type="text" name="t_period_plan_h_seisan_shuryo_date_from" value="<?php echo html::e($this->request["t_period_plan_h_seisan_shuryo_date_from"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;">～
							<input type="text" name="t_period_plan_h_seisan_shuryo_date_to" value="<?php echo html::e($this->request["t_period_plan_h_seisan_shuryo_date_to"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;">
						</div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-sm-6 form-inline">
						表示件数 <input type="text" name="limit" value="<?php echo html::e($this->request["limit"]); ?>" class="form-control num" style="width:5em; ime-mode: disabled;" maxlength="4">
					</div>
					<div class="col-sm-6 text-right">
						<button type="button" onclick="clearSearchForm();" class="btn btn-default">条件クリア</button>
						<button type="button" class="btn btn-primary fat-btn btn_click" a="search" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="">
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="panel-body">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-12 text-right">
						<div class="form-inline">
							<input type="text" name="work_plan_date" value="<?php echo html::e($this->request["work_plan_date"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;"> の週 
							<button type="button" class="btn btn-success btn_create_plan" a="weekly_work_plan"><span class="glyphicon glyphicon-wrench"></span>　生産計画作成　</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>

	<div class="cResultList">

		<?php echo html::pageInfo($this->vars["m"]); ?>
		<?php echo html::pager($this->vars["m"], $this->request); ?>

		<table class="table table-bordered">
			<colgroup>
				<col style="width:  2%;" />
				<col style="width:  5%;" />
				<col style="width:  9%;" />
				<col style="width: 12%;" />
				<col style="width: 18%;" />
				<col style="width:  5%;" />
				<col style="width:  5%;" />
				<col style="width:  5%;" />
				<col style="width:  8%;" />
				<col style="width:  8%;" />
				<col style="width:  8%;" />
				<col style="width: 15%;" />
			</colgroup>
			<thead>
				<tr>
					<th>&nbsp;</th>
					<th>期間計画No</th>
					<th>目標生産予定日</th>
					<th colspan="2">商品名</th>
					<th>個数</th>
					<th>C/S</th>
					<th>片段サイズ</th>
					<th>片段生産枚数</th>
					<th>生産ブロック数</th>
					<th>生産コア数</th>
					<th>メモ</th>
				</tr>
			</thead>
			<tbody>

<?php

			//表示用に片段枚数によるへーベー数を算出
			$_tmp = array();
			foreach ($this->vars["list"] as $v) {
				//ヘッダーid、片段サイズ毎にへーベー数を格納（重複データが存在するため一旦片段サイズ毎に分ける）
				$_tmp[$v->t_period_plan_h_id][$v->t_period_plan_d_katadan_size] = cp::hebe_calc($v->t_period_plan_d_katadan_size, 1, $v->t_period_plan_s_katadan_su);
			}

			//ヘッダーidごとに再計算
			$hebe_su = array();
			foreach ($_tmp as $k_1 => $v_1) {
				foreach ($v_1 as $k_2 => $v_2) {
					$hebe_su[$k_1] = $hebe_su[$k_1] + $v_2;
				}
			}

			$cnt = 0;
			$cn = 0;

			$_katadan_size = "";

			foreach ($this->vars["list"] as $v) {
				$cnt++;

?>

			<tr <?php echo constant::$list_bg_color[$cn]; ?>>

<?php

				if ($cnt == 1) {

?>

				<td rowspan="<?php echo $v->t_period_plan_h_d_cnt; ?>"><div class='div_chk'><input type="checkbox" name="t_period_plan_h_ids[]" value="<?php echo $v->t_period_plan_h_id ?>"></div></td>
				<td rowspan="<?php echo $v->t_period_plan_h_d_cnt; ?>">
					<a href="?a=detail&t_period_plan_h_id=<?php echo $v->t_period_plan_h_id ?><?php echo html::e($this->vars["map"]["from"]); ?>" target="_blank"><span class="glyphicon glyphicon-file"></span> <?php echo $v->t_period_plan_h_id ?></a>
					<div>&nbsp;</div>
					<div><?php echo html::nf($hebe_su[$v->t_period_plan_h_id]); ?></div>
				</td>
				<td rowspan="<?php echo $v->t_period_plan_h_d_cnt; ?>">
					<div><?php echo html::dateFormat($v->t_period_plan_h_seisan_shuryo_date, "Y年m月d日") ?></div>
					<div>&nbsp;</div>

<?php

					//受注情報を表示
					if (is_array($this->vars["period_order_ids"][$v->t_period_plan_h_id])) {
						foreach ((array)$this->vars["period_order_ids"][$v->t_period_plan_h_id] as $_k => $_v) {
							$lnk = $this->baseUrl. "/order/maker_order_input/?a=input&t_order_h_id=". $_v;

?>

					<div class="label label-success"><a href="<?php echo $lnk; ?>" target="_blank">受注No <?php echo $_v; ?></a></div>

<?php

						}
					} else {
						//period_order_idsに値がない場合は受注情報が変更されたので注意を促す

?>

					<div class="label label-danger">受注情報が変更されました</div>
					<div class="label label-danger">・期間計画データを再作成</div>
					<div class="label label-danger">・週間作業計画を再作成</div>

<?php

					}

?>

					<div>&nbsp;</div>

<?php

					//週間作業計画を表示
					foreach ((array)$this->vars["period_plan_ids"][$v->t_period_plan_h_id] as $_k => $_v) {
						$lnk = $this->baseUrl. "/production_control/t_weekly_work_plan?a=input&t_weekly_work_plan_h_id=". $_v;

?>

					<div class="label label-warning"><a href="<?php echo $lnk; ?>" target="_blank">週間作業計画No <?php echo $_v; ?></a></div>

<?php

					}

?>

<?php

					//受注情報を変更して週間作業計画の情報が消えてしまったが作業が終わっておりデータ作成が不要だが表示させたい場合など
					if ($v->t_period_plan_h_weekly_work_plan_id) {

?>

					<div class="label label-warning">週間作業計画No <?php echo $v->t_period_plan_h_weekly_work_plan_id; ?></div>

<?php

					}

?>

				</td>

<?php

				}

?>

				<td><?php echo html::e($v->m_product_abbreviation); ?></td>
				<td><?php echo html::e($v->m_product_nm); ?></td>
				<td class="right"><?php echo html::nf($v->t_period_plan_d_ps); ?></td>
				<td class="right"><?php echo html::nf($v->t_period_plan_d_cs); ?></td>

<?php

				//注文が切り替わった場合か、片段サイズが変わった場合
				if (($cnt == 1) || ($_katadan_size != $v->t_period_plan_s_katadan_size)) {
					$_katadan_size = $v->t_period_plan_s_katadan_size;

?>

				<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" class="center"><?php echo html::e($v->t_period_plan_s_katadan_size); ?></td>
				<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" class="right"><?php echo html::nf($v->t_period_plan_s_katadan_su); ?></td>
				<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" class="right"><?php echo html::nf($v->t_period_plan_s_block_su); ?></td>
				<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" class="right"><?php echo html::nf($v->t_period_plan_s_core_su); ?></td>

<?php

				}

?>


<?php

				if ($cnt == 1) {

?>

				<td rowspan="<?php echo $v->t_period_plan_h_d_cnt; ?>"><?php echo nl2br(html::e($v->t_period_plan_h_note)) ?></td>


<?php

				}

?>

			</tr>

<?php

				//注文が切り替わった場合初期化
				if ($cnt == $v->t_period_plan_h_d_cnt) {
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
</form>

<?php

	} else {
		echo "<p>対象はありません。</p>";
	}

?>
<script>
$(function(){
	$(document).on("click", ".btn_click", function() {
		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
	});

	$(document).on("click", ".btn_create_plan", function() {
		var check_count = $(".div_chk :checked").length;
		if (check_count == 0) {
			alert("作成データを選択してください。");
			return false;
		}

		var work_plan_date = $("input[name=work_plan_date]").val();
		if (work_plan_date == "") {
			alert("生産計画を作成する週を入力してください。");
			return false;
		}

		if (confirm("生産計画作成しますか？")) {
			$("input[name=a]").val($(this).attr("a"));
			$("#searchConditions").submit();
		}
	});
});
</script>
