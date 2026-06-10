<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-2">
						<label>ステータス</label>
						<select name="t_weekly_work_plan_h_status" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$statuses, $this->request["t_weekly_work_plan_h_status"]); ?>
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
						<input type="hidden" name="order" value="<?php echo html::e($this->request["order"]); ?>">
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

	<table class="table table-striped table-bordered table-hover">
		<colgroup>
			<col style="width:  5%;" />
			<col style="width:  5%;" />
			<col style="width:  5%;" />
			<col style="width: 15%;" />
			<col style="" />
		</colgroup>
		<thead>
			<tr>
				<th>詳細</th>
				<th>id</th>
				<th>ステータス</th>
				<th>作業期間</th>
				<th>メモ</th>
			</tr>
		</thead>
		<tbody>

<?php

		foreach ($this->vars["list"] as $v) {

?>

		<tr>
			<td class="text-center"><a href="?a=input&t_weekly_work_plan_h_id=<?php echo $v->t_weekly_work_plan_h_id ?>"><span class="glyphicon glyphicon-file"></span> 編集</a></td>
			<td><?php echo $v->t_weekly_work_plan_h_id ?></td>
			<td>
				<div class="col-sm-12">
					<select name="t_weekly_work_plan_h_status" class="form-control change_status" t_weekly_work_plan_h_id="<?php echo $v->t_weekly_work_plan_h_id ?>">
						<?php echo html::options(constant::$statuses, $v->t_weekly_work_plan_h_status); ?>
					</select>
				</div>
			</td>
			<td><?php echo html::dateFormat($v->t_weekly_work_plan_h_start_date, "Y年m月d日"); ?> ～ <?php echo html::dateFormat($v->t_weekly_work_plan_h_end_date, "Y年m月d日"); ?></td>
			<td><?php echo nl2br(html::e($v->t_weekly_work_plan_h_note)) ?></td>
		</tr>

<?php

		}

?>

		</tbody>
	</table>
	<?php echo html::pager($this->vars["m"], $this->request); ?>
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

	//ステータス変更
	$(document).on("change", ".change_status", function() {
		//ステータス状況を書き込む
		var id = $(this).attr("t_weekly_work_plan_h_id");
		var status = $(this).val();

		change_status(id, status);
	});

	function change_status(id, status)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_t_weekly_work_plan"
			,dataType: "json"
			,data: {
				"t_weekly_work_plan_h_id" : id,

				"t_weekly_work_plan_h_status" : status,
				"a" : "aj_change_status"
			}
			,success: function(data) {
			}
		});
	}
});
</script>
