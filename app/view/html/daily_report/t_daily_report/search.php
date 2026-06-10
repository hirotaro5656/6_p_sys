<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-8">
						<div class="form-inline">
							<label>作業日</label><br>
							<input type="text" name="t_daily_report_h_client_working_date_from" value="<?php echo html::e($this->request["t_daily_report_h_client_working_date_from"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">～
							<input type="text" name="t_daily_report_h_client_working_date_to" value="<?php echo html::e($this->request["t_daily_report_h_client_working_date_to"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">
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
			<col style="width: 34%;" />
			<col style="width:  6%;" />
			<col style="width: 10%;" />
			<col style="" />
		</colgroup>
		<thead>
			<tr>
				<th>詳細</th>
				<th>作業日</th>
				<th>商品名</th>
				<th>C/S</th>
				<th>ロットNo</th>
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

			<td rowspan="<?php echo $v->t_daily_report_h_d_cnt; ?>"><a href="?a=input&t_daily_report_h_id=<?php echo $v->t_daily_report_h_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> <?php echo $v->t_daily_report_h_id ?></a></td>
			<td rowspan="<?php echo $v->t_daily_report_h_d_cnt; ?>"><?php echo html::dateFormat($v->t_daily_report_h_client_working_date, "m月d日") ?></td>

<?php

			}

?>

			<td><?php echo html::e($v->m_product_abbreviation); ?></td>
			<td class="right"><?php echo number_format($v->t_daily_report_d_cs); ?></td>
			<td><?php echo html::e($v->t_daily_report_d_lot_no); ?></td>
			<td><?php echo nl2br(html::e($v->t_daily_report_d_note)); ?></td>
		</tr>

<?php

			//生産商品が切り替わった場合初期化
			if ($cnt == $v->t_daily_report_h_d_cnt) {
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
		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
	});
});
</script>
