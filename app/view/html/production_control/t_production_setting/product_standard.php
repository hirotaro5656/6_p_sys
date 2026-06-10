<style>
/* 枠線を打ち消す */
.table > tbody > tr > .td_noborder {
	 border-top-width: initial;
	 border-top-style: initial;
	 border-top-color: initial;
}
</style>

<form action="" method="post" class="" id="form1">
	<div>
		<ul class="nav nav-tabs">
			<li><a href="?a=production_setting"><span class="glyphicon glyphicon-edit"></span> 商品設定</a></li>
			<li class="active"><a href="?a=product_standard"><span class="glyphicon glyphicon-edit"></span> 規格設定</a></li>
		</ul>
	</div>

	<div class="panel panel-default">
		<div class="panel-body">
			<div class="row">
				<table class="table">
					<colgroup>
						<col style="width: 10%">
						<col style="width: 15%">
						<col style="width: 20%">
						<col style="">
					</colgroup>
					<tr>
						<td class="td_noborder">
							<div class="col-sm-12">
								<select class="form-control standard_input" size="9" name="m_product_standard_id">
									<?php echo html::options($this->vars["m_product_standard_pulldown"], $this->request["m_product_standard_id"]); ?>
								</select>
							</div>
						</td>

						<td class="td_noborder">

<?php

						if (count($this->vars["standard_list"])) {

?>

							<div class="col-sm-12">
								<h3 class="center">商品リスト</h3>
								<ul style="padding-left: 20px;">

<?php

							foreach ($this->vars["standard_list"] as $v) {

?>

    								<li><a href="?a=production_setting&m_client_id=<?php echo $v->m_product_client_id; ?>&m_product_id=<?php echo $v->t_production_setting_id; ?>"><?php echo $v->m_product_abbreviation; ?></a></li>

<?php

							}

?>

								</ul>
							</div>

<?php

						}

?>

						</td>

						<td class="td_noborder">

<?php

						if (strlen($this->vars["m"]->m_product_standard_id)) {

?>

							<div class="cResultList col-sm-12">
								<h3 class="center">規格</h3>
								<table class="table table-striped table-bordered table-hover">
									<colgroup>
										<col style="width: 20%">
										<col style="width: 15%">
										<col style="">
									</colgroup>
									<tr>
										<th>片段</th>
										<td rowspan="2" class="center">
											&nbsp;<input style="text-align: center;" type="tel" name="m_product_standard_katadan_kikaku" value="<?php echo html::e($v->m_product_standard_katadan_kikaku); ?>" class="form-control standard_kikaku_size_input" style="width:3em;">
										</td>
										<td>
											<input type="number" name="m_product_standard_katadan_size" value="<?php echo html::e($v->m_product_standard_katadan_size); ?>" class="form-control standard_kikaku_size_input" style="width:4em;">
										</td>
									</tr>
									<tr>
										<th>積層</th>
										<td>
											<div class="form-inline">
												<input type="number" name="m_product_standard_block_size" value="<?php echo html::e($v->m_product_standard_block_size); ?>" class="form-control standard_kikaku_size_input" style="width:4em;">
											</div>
										</td>
									</tr>
									<tr>
										<th>積層数</th>
										<td colspan="2">
											<div class="form-inline">
												<input type="number" name="m_product_standard_sekiso_su" value="<?php echo html::e($v->m_product_standard_sekiso_su); ?>" class="form-control standard_kikaku_size_input" style="width:4em;">
											</div>
										</td>
									</tr>
								</table>
							</div>

<?php

						}	//入力エリア

?>

						</td>

						<td class="td_noborder">

<?php

						if (count($this->vars["list"])) {

?>

							<div class="cResultList col-sm-12">
								<h3 class="center">生産上限</h3>
								<table class="table table-striped table-bordered table-hover">
									<colgroup>
										<col style="width: 20%">
										<col style="">
									</colgroup>

<?php

							foreach ((array)$this->vars["list"] as $k => $v) {

?>

									<tr>
										<th><?php echo $v->t_production_day_limit_machine_name; ?></th>
										<td>
											<input type="number" name="t_production_day_limit_su_<?php echo $v->t_production_day_limit_id; ?>" value="<?php echo html::e($v->t_production_day_limit_su); ?>" class="form-control standard_limit_input" style="width:10em;" t_production_day_limit_id="<?php echo $v->t_production_day_limit_id; ?>">
										</td>
									</tr>

<?php

							}

?>

								</table>
							</div>

<?php

						}

?>

						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>

	<input type="hidden" name="a" value="">
</form>

<script>
$(function() {
	//グループを選択
	$(document).on("change", ".standard_input", function() {
		$("input[name=a]").val("product_standard");
		$("#form1").submit();
	});

	//片段・積層規格入力
	$(document).on("change", ".standard_kikaku_size_input", function() {
		//片段・積層規格を書き込む
		var standard_id = $("select[name='m_product_standard_id']").val();

		standard_kikaku_size_input(standard_id);
	});

	function standard_kikaku_size_input(standard_id)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_product_setting"
			,dataType: "json"
			,data: {
				"m_product_standard_id" : standard_id,

				"m_product_standard_katadan_kikaku" : $("input[name='m_product_standard_katadan_kikaku']").val(),
				"m_product_standard_katadan_size" : $("input[name='m_product_standard_katadan_size']").val(),
				"m_product_standard_block_size" : $("input[name='m_product_standard_block_size']").val(),
				"m_product_standard_sekiso_su" : $("input[name='m_product_standard_sekiso_su']").val(),
				"a" : "aj_standard_kikaku_size_input"
			}
			,success: function(data) {

			}
		});
	}

	//各機械の一日の上限数情報の変更
	$(document).on("change", ".standard_limit_input", function() {
		//一日の上限数を書き込む
		var limit_id = $(this).attr("t_production_day_limit_id");

		standard_limit_input(limit_id);
	});

	function standard_limit_input(limit_id)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_product_setting"
			,dataType: "json"
			,data: {
				"t_production_day_limit_id" : limit_id,

				"t_production_day_limit_su" : $("input[name='t_production_day_limit_su_" + limit_id + "']").val(),
				"a" : "aj_standard_limit_input"
			}
			,success: function(data) {

			}
		});
	}
});
</script>
