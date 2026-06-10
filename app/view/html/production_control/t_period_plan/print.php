<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 計画データ一覧</a></li>
	<li><a href="?a=create"><span class="glyphicon glyphicon-plus"></span> 期間計画データ作成</a></li>
	<li class="active"><a href="?a=printing"><span class="glyphicon glyphicon-print"></span> 期間計画データ印刷</a></li>
</ul>

<form action="" method="post" class="" id="form1">
	<table class="table table-bordered table-striped" style="margin-top: 16px;">
	<colgroup>
		<col style="width:20%">
		<col style="">
	</colgroup>
		<tr>
			<th>目標生産予定日</th>
			<td>
				<div class="col-sm-12 form-inline">
					<input type="text" name="nengetsu" value="<?php echo html::e($this->request["nengetsu"]) ?>" class="form-control ympicker" style="ime-mode: disabled;">
				</div>
			</td>
		</tr>
	</table>

	<div class="form-actions">
		<button type="button" class="btn btn-primary pdf_output" exec="1"><span class="glyphicon glyphicon-print"></span>　印　刷　</button>
		<input type="hidden" name="a" value="">
		<input type="hidden" name="pdf_kbn" value="">
	</div>
</form>

<script type="text/javascript">
	//印刷ボタン
	$(document).on("click", ".pdf_output", function() {
		$("input[name=a]").val("pdf_output");
		$("input[name=pdf_kbn]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
