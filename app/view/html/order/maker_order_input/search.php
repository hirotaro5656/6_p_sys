<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-1">
						<label>ステータス</label>
						<select name="t_order_h_status" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$statuses, $this->request["t_order_h_status"]); ?>
						</select>
					</div>
					<div class="col-sm-2">
						<label>メーカー</label>
						<select name="t_order_h_client_id" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_client_list_pulldown"], $this->request["t_order_h_client_id"]); ?>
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
						<button type="button" class="btn btn-primary fat-btn btn_click" a="search" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="">
						<input type="hidden" name="t_order_h_kbn" value="1">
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
			<col style="width:  4%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 20%;" />
			<col style="width:  5%;" />
			<col style="width:  5%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 26%;" />
		</colgroup>
		<thead>
			<tr>
				<th>受注No</th>
				<th>メーカー</th>
				<th>発行日</th>
				<th>商品名</th>
				<th>個数</th>
				<th>C/S</th>
				<th>納期</th>
				<th>目標生産予定日</th>
				<th>メモ</th>
			</tr>
		</thead>
		<tbody>

<?php

		$cnt = 0;
		$cn = 0;

		foreach ($this->vars["list"] as $v) {
			$cnt++;

?>

		<tr <?php echo constant::$list_bg_color[$cn]; ?>>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><a href="?a=input&t_order_h_id=<?php echo $v->t_order_h_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> <?php echo $v->t_order_h_id ?></a></td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>">
				<?php echo html::e($v->m_client_nm) ?>
					<div>&nbsp;</div>

<?php

					//期間計画情報を表示
					if (is_array($this->vars["order_ids"][$v->t_order_h_id])) {
						foreach ((array)$this->vars["order_ids"][$v->t_order_h_id] as $_k => $_v) {
							$lnk = $this->baseUrl. "/production_control/t_period_plan?a=detail&t_period_plan_h_id=". $_v;

?>

					<div class="label label-info"><a href="<?php echo $lnk; ?>" target="_blank">期間計画No <?php echo $_v; ?></a></div>

<?php

						}
					} else {

?>

					<div class="label label-danger">期間計画が作成されていません</div>

<?php

					}

?>

					<div>&nbsp;</div>

<?php

					//週間作業計画を表示
					foreach ((array)$this->vars["weekly_work_plan_ids"][$v->t_order_h_id] as $_k => $_v) {
						$lnk = $this->baseUrl. "/production_control/t_weekly_work_plan?a=input&t_weekly_work_plan_h_id=". $_v;

?>

					<div class="label label-warning"><a href="<?php echo $lnk; ?>" target="_blank">週間作業計画No <?php echo $_v; ?></a></div>

<?php

					}

?>

<?php

					//受注情報を変更して週間作業計画の情報が消えてしまったが作業が終わっておりデータ作成が不要だが表示させたい場合など
					if ($this->vars["weekly_del_work_plan_ids"][$v->t_order_h_id]) {

?>

					<div class="label label-warning">週間作業計画No <?php echo $this->vars["weekly_del_work_plan_ids"][$v->t_order_h_id]; ?></div>

<?php

					}

?>

			</td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><?php echo html::dateFormat($v->t_order_h_issue_date, "Y年m月d日") ?></td>

<?php

			}

?>

			<td><?php echo html::e($v->m_product_nm); ?></td>
			<td class="right"><?php echo html::nf($v->t_order_d_ps); ?></td>
			<td class="right"><?php echo html::nf($v->t_order_d_cs); ?></td>
			<td><?php echo html::dateFormat($v->t_order_d_kibo_noki_date, "Y年m月d日"); ?></td>
			<td><?php echo html::dateFormat($v->t_order_d_seisan_shuryo_date, "Y年m月d日"); ?></td>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><?php echo nl2br(html::e($v->t_order_h_note)) ?></td>

<?php

			}

?>

		</tr>

<?php

			//注文が切り替わった場合初期化
			if ($cnt == $v->t_order_h_d_cnt) {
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
	$(document).on("click", ".btn_click", function() {
		//爪とぎのみ
		$("input[name=t_order_h_kbn]").val("1");

		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
	});
});
</script>
