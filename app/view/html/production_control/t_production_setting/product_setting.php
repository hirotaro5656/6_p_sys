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
			<li class="active"><a href="?a=production_setting"><span class="glyphicon glyphicon-edit"></span> 商品設定</a></li>
			<li><a href="?a=product_standard"><span class="glyphicon glyphicon-edit"></span> 規格設定</a></li>
		</ul>
	</div>

	<div class="panel panel-default">
		<div class="panel-body">
			<div class="row">
				<table class="table">
					<colgroup>
						<col style="width: 10%">
						<col style="width: 15%">
						<col style="">
					</colgroup>
					<tr>
						<td class="td_noborder">
							<div class="col-sm-12">
								<select class="form-control client_input" size="7" name="m_client_id">
									<?php echo html::options($this->vars["m_client_list_pulldown"], $this->request["m_client_id"]); ?>
								</select>
							</div>
						</td>

						<td class="td_noborder">
							<div class="col-sm-12">
								<select class="form-control product_input" size="20" name="m_product_id">
									<?php echo html::options($this->vars["m_product_list_pulldown"], $this->request["m_product_id"]); ?>
								</select>
							</div>
						</td>

						<td class="td_noborder">

<?php

						if (strlen($this->vars["m"]->t_production_setting_id)) {
							$table_html = '
								<table class="table table-striped table-bordered table-hover">
									<colgroup>
										<col style="width: 11%">
										<col style="">
									</colgroup>';

?>

							<div class="cResultList">
								<h2 class="center"><a href="?a=product_standard&m_product_standard_id=<?php echo $this->vars["m"]->m_product_product_standard_id; ?>"><?php echo $this->vars["m"]->m_product_abbreviation; ?></a></h2>
								<div class="center"><?php echo $this->vars["m"]->m_product_nm; ?></div>
								<div class="center">（入り数）<?php echo html::e($this->vars["m"]->m_product_iri_su); ?></div>

								<h3 class="center">生産</h3>
								<?php echo $table_html; ?>
									<tr>
										<th>生産数</th>
										<td>
											<div class="form-inline"><input type="number" name="t_production_setting_production_number" value="<?php echo html::e($this->vars["m"]->t_production_setting_production_number); ?>" class="form-control production_input" style="width: 5em;"> ps</div>
										</td>
									</tr>
									<tr>
										<th>完成日</th>
										<td>
											<div><input type="tel" name="t_production_setting_product_complete_date" value="<?php echo html::dateFormat($this->vars["m"]->t_production_setting_product_complete_date); ?>" class="form-control lcCalendar lead_time_input"></div>
										</td>
									</tr>
									<tr>
										<th>保有日数</th>
										<td>
											<div><input type="number" name="t_production_setting_owned_days" value="<?php echo html::e($this->vars["m"]->t_production_setting_owned_days); ?>" class="form-control lead_time_input" style="width: 4em;"></div>
										</td>
									</tr>
									<tr>
										<th>リードタイム</th>
										<td>
											<div class="form-inline">
												<input type="number" name="t_production_setting_product_lead_time" value="<?php echo html::e($this->vars["m"]->t_production_setting_product_lead_time); ?>" class="form-control lead_time_input" style="width: 4em;"> 日　　
												<span id="t_production_setting_next_create_date"><?php echo html::dateFormat($this->vars["m"]->t_production_setting_next_create_date, ""); ?></span>
											</div>
										</td>
									</tr>
								</table>

								<h3 class="center">片段</h3>
								<?php echo $table_html; ?>
									<tr>
										<th>リードタイム</th>
										<td>
											<div class="form-inline">
												<input type="number" name="t_production_setting_katadan_lead_time" value="<?php echo html::e($this->vars["m"]->t_production_setting_katadan_lead_time); ?>" class="form-control lead_time_input" style="width: 4em;"> 日　　
												<span id="t_production_setting_katadan_date"><?php echo html::dateFormat($this->vars["m"]->t_production_setting_katadan_date, ""); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<th>作成数</th>
										<td>
											<div class="form-inline">
												<div>コア数：<input type="number" name="m_product_core_su" value="<?php echo html::e($this->vars["m"]->m_product_core_su); ?>" class="form-control production_input" style="width: 4em;"></div>
												<div>カット：<input type="number" name="m_product_cut_su" value="<?php echo html::e($this->vars["m"]->m_product_cut_su); ?>" class="form-control production_input" style="width: 4em;"></div>
												<div>積　層：<?php echo html::e($this->vars["group"]->m_product_standard_sekiso_su); ?></div>
												<input type="hidden" name="m_product_standard_sekiso_su" value="<?php echo html::e($this->vars["group"]->m_product_standard_sekiso_su); ?>">
												<div style="margin-top: 10px;" id="t_production_setting_katadan_maisu">計：<?php echo html::nf($this->vars["m"]->t_production_setting_katadan_maisu); ?>枚</div>
											</div>
										</td>
									</tr>
								</table>

								<h3 class="center">積層</h3>
								<?php echo $table_html; ?>
									<tr>
										<th>リードタイム</th>
										<td>
											<div class="form-inline">
												<input type="number" name="t_production_setting_sekiso_lead_time" value="<?php echo html::e($this->vars["m"]->t_production_setting_sekiso_lead_time); ?>" class="form-control lead_time_input" style="width: 4em;"> 日　　
												<span id="t_production_setting_sekiso_date"><?php echo html::dateFormat($this->vars["m"]->t_production_setting_sekiso_date, ""); ?></span>
											</div>
										</td>
									</tr>
									<tr>
										<th>作成数</th>
										<td>
											<div id="t_production_setting_sekiso_block_su"><?php echo html::nf($this->vars["m"]->t_production_setting_sekiso_block_su); ?>個</div>
										</td>
									</tr>
								</table>

								<h3 class="center">カット</h3>
								<?php echo $table_html; ?>
									<tr>
										<th>リードタイム</th>
										<td>
											<div class="form-inline">
												<input type="number" name="t_production_setting_cut_lead_time" value="<?php echo html::e($this->vars["m"]->t_production_setting_cut_lead_time); ?>" class="form-control lead_time_input" style="width: 4em;"> 日　　
												<span id="t_production_setting_cut_date"><?php echo html::dateFormat($this->vars["m"]->t_production_setting_cut_date, ""); ?></span>
											</div>
										</td>
									</tr>
								</table>

								<h3 class="center">セット</h3>
								<?php echo $table_html; ?>
									<tr>
										<th>リードタイム</th>
										<td>
											<div class="form-inline">
												<input type="number" name="t_production_setting_set_lead_time" value="<?php echo html::e($this->vars["m"]->t_production_setting_set_lead_time); ?>" class="form-control lead_time_input" style="width: 4em;"> 日　　
												<span id="t_production_setting_set_date"><?php echo html::dateFormat($this->vars["m"]->t_production_setting_set_date, ""); ?></span>
											</div>
										</td>
									</tr>
								</table>

								<h3 class="center">備考</h3>
								<?php echo $table_html; ?>
									<tr>
										<td colspan="2">
											<div>
												<textarea name="m_product_note" rows="5" cols="80" class="form-control product_info_input" style="ime-mode: active;"><?php echo html::e($this->vars["m"]->m_product_note); ?></textarea>
											</div>
										</td>
									</tr>
								</table>
							</div>

<?php

						}	//入力エリア

?>

						</td>
					</tr>
				</table>
			</div>
		</div>
	</div>

	<input type="hidden" name="a" value="">
	<input type="hidden" name="t_production_setting_id" value="<?php echo $this->vars["m"]->t_production_setting_id; ?>">
	<input type="hidden" name="t_production_setting_product_id" value="<?php echo $this->vars["m"]->t_production_setting_product_id; ?>">
</form>

<script>
$(function() {
	//クライアントを選択
	$(document).on("change", ".client_input", function() {
		//クライアントが変わるので選択された商品を削除
		$("select[name='m_product_id']").val(0);
		$("input[name=a]").val("product_setting");
		$("#form1").submit();
	});

	//商品を選択
	$(document).on("change", ".product_input", function() {
		$("#form1").submit();
	});

	//リードタイム系入力
	$(document).on("change", ".lead_time_input", function() {
		//リードタイム系を書き込む
		var planning_id = $("input[name='t_production_setting_id']").val();

		lead_time_input(planning_id);
	});

	function lead_time_input(planning_id)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_product_setting"
			,dataType: "json"
			,data: {
				"t_production_setting_id" : planning_id,

				"t_production_setting_product_complete_date" : $("input[name='t_production_setting_product_complete_date']").val(),
				"t_production_setting_owned_days" : $("input[name='t_production_setting_owned_days']").val(),
				"t_production_setting_product_lead_time" : $("input[name='t_production_setting_product_lead_time']").val(),
				"t_production_setting_katadan_lead_time" : $("input[name='t_production_setting_katadan_lead_time']").val(),
				"t_production_setting_sekiso_lead_time" : $("input[name='t_production_setting_sekiso_lead_time']").val(),
				"t_production_setting_cut_lead_time" : $("input[name='t_production_setting_cut_lead_time']").val(),
				"t_production_setting_set_lead_time" : $("input[name='t_production_setting_set_lead_time']").val(),
				"a" : "aj_lead_time_input"
			}
			,success: function(data) {
				$("#t_production_setting_next_create_date").html(data.t_production_setting_next_create_date);
				$("#t_production_setting_katadan_date").html(data.t_production_setting_katadan_date);
				$("#t_production_setting_sekiso_date").html(data.t_production_setting_sekiso_date);
				$("#t_production_setting_cut_date").html(data.t_production_setting_cut_date);
				$("#t_production_setting_set_date").html(data.t_production_setting_set_date);
			}
		});
	}

	//生産系入力
	$(document).on("change", ".production_input", function() {
		//生産系を書き込む
		var planning_id = $("input[name='t_production_setting_id']").val();
		var product_id = $("input[name='t_production_setting_product_id']").val();

		production_input(planning_id, product_id);
	});

	function production_input(planning_id, product_id)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_product_setting"
			,dataType: "json"
			,data: {
				"t_production_setting_id" : planning_id,
				"m_product_id" : product_id,

				"t_production_setting_production_number" : $("input[name='t_production_setting_production_number']").val(),

				"m_product_core_su" : $("input[name='m_product_core_su']").val(),
				"m_product_cut_su" : $("input[name='m_product_cut_su']").val(),

				"m_product_standard_sekiso_su" : $("input[name='m_product_standard_sekiso_su']").val(),
				"a" : "aj_production_input"
			}
			,success: function(data) {
				//片段枚数
				$("#t_production_setting_katadan_maisu").html("計：" + data.t_production_setting_katadan_maisu + "枚");
				//ブロック数
				$("#t_production_setting_sekiso_block_su").html(data.t_production_setting_sekiso_block_su + "個");
			}
		});
	}

	//その他入力
	$(document).on("change", ".product_info_input", function() {
		//その他の情報を書き込む
		var product_id = $("input[name='t_production_setting_product_id']").val();

		product_info_input(product_id);
	});

	function product_info_input(product_id)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/production_control/aj_product_setting"
			,dataType: "json"
			,data: {
				"m_product_id" : product_id,

				"m_product_note" : $("textarea[name='m_product_note']").val(),
				"a" : "aj_product_info_input"
			}
			,success: function(data) {
			}
		});
	}
});
</script>
