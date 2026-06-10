<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 計画データ一覧</a></li>
	<li class="active"><a href="?a=create"><span class="glyphicon glyphicon-plus"></span> 期間計画データ作成</a></li>
	<li><a href="?a=printing"><span class="glyphicon glyphicon-print"></span> 期間計画データ印刷</a></li>
</ul>

<form action="" method="post" class="" id="form1"
			onsubmit="return confirm('作成します。よろしいですか？');">

	<h4>生産予定商品（受注データにて設定）に設定されている目標生産予定日毎の計画データを作成します。</h4>

	<table class="table table-bordered table-striped" style="margin-top: 16px;">
	<colgroup>
		<col style="width:10%">
		<col style="">
	</colgroup>
		<tr>
			<th>目標生産予定日</th>
			<td>
				<div class="col-sm-12 form-inline">
					<input type="text" name="t_period_plan_h_seisan_shuryo_date_from" value="<?php echo html::dateFormat($this->request["t_period_plan_h_seisan_shuryo_date_from"]); ?>" class="form-control lcCalendar">　～　
					<input type="text" name="t_period_plan_h_seisan_shuryo_date_to" value="<?php echo html::dateFormat($this->request["t_period_plan_h_seisan_shuryo_date_to"]); ?>" class="form-control lcCalendar">
				</div>
			</td>
		</tr>
	</table>

	<div class="form-actions">
		<button type="button" class="btn btn-primary exec" exec="create_register"><span class="glyphicon glyphicon-pencil"></span>　作　成　</button>
		<input type="hidden" name="a" value="">
		<input type="hidden" name="t_period_plan_h_id" value="<?php echo html::e($this->vars["m"]->t_period_plan_h_id); ?>">
	</div>
</form>

<script type="text/javascript">
	//実行ボタン
	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
