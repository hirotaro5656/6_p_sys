<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>&t_order_h_status=1&t_order_h_kbn=1"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_order_h_id) { ?>
	<li class="active"><a href="?a=input&t_order_h_id=<?php echo $this->vars["m"]->t_order_h_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } else { ?>
	<li class="active"><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } ?>
</ul>

<form action="" method="post" class="" id="form1"
			onsubmit="return confirm('登録します。よろしいですか？');">

	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width:10%">
		<col style="">
	</colgroup>
		<tr>
			<th>メーカー</th>
			<td>
				<div class="col-sm-2">
				<?php if (strlen($this->vars["m"]->t_order_h_id)) {?>
				<?php echo html::e($this->vars["m_client_list_pulldown"][$this->vars["m"]->t_order_h_client_id]); ?>
				<?php } else { ?>
					<select name="t_order_h_client_id" class="form-control maker_input">
						<option value=""> - - - </option>
						<?php echo html::options($this->vars["m_client_list_pulldown"], $this->vars["m"]->t_order_h_client_id); ?>
					</select>
				<?php } ?>

					<input type="hidden" id="t_order_h_client_id" value="<?php echo $this->vars["m"]->t_order_h_client_id; ?>">
				</div>
			</td>
		</tr>
		<tr>
			<th>発行日</th>
			<td>
				<div class="col-sm-2">
					<input type="text" name="t_order_h_issue_date" value="<?php echo html::dateFormat($this->vars["m"]->t_order_h_issue_date); ?>" class="form-control lcCalendar" autocomplete="off">
				</div>
			</td>
		</tr>
		<tr>
			<th>メモ</th>
			<td><textarea name="t_order_h_note" rows="5" cols="80" class="form-control order_h_input" style="ime-mode: active;"><?php echo html::e($this->vars["m"]->t_order_h_note); ?></textarea></td>
		</tr>
		<!-- 一旦非表示 -->
		<tr class="hide">
			<th>ステータス</th>
			<td>
				<div class="col-sm-2">
					<select name="t_order_h_status" class="form-control">
						<?php echo html::options(constant::$statuses, $this->vars["m"]->t_order_h_status); ?>
					</select>
				</div>
			</td>
		</tr>
	</table>

	<div class="form-actions" style="margin-bottom: 16px;">
		<button type="button" class="btn btn-primary exec" exec="register"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
	</div>

	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width: 2%">
		<col style="width:30%">
		<col style="width:10%">
		<col style="width:10%">
		<col style="width: 5%">
		<col style="width: 5%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th>&nbsp;</th>
			<th>商品名</th>
			<th>納期</th>
			<th>目標生産予定日</th>
			<th>個数</th>
			<th>C/S</th>
			<th>メモ</th>
		</tr>
	</thead>

<?php

		for ($i = 0; $i < 20; $i++) {
			$v = $this->vars["list"][$i];

?>

		<tr>
			<td class="center">
				<?php echo $i + 1; ?>
				<input type="hidden" name="t_order_d_id[]" value="<?php echo html::e($v->t_order_d_id); ?>">
				<input type="hidden" name="t_order_d_sotobako_flg[]" value="<?php echo html::e($v->t_order_d_sotobako_flg); ?>">
			</td>

			<td>
				<div class="col-sm-12">
					<select name="t_order_d_product_id[]" class="form-control select_product product_change" id="t_order_d_product_id_<?php echo $i; ?>" no="<?php echo $i; ?>">
						<option value=""> - - - </option>
						<?php echo html::options($this->vars["m_product_list_pulldown"], $v->t_order_d_product_id); ?>
					</select>
				</div>
			</td>
			<td>
				<input type="text" name="t_order_d_kibo_noki_date[]" value="<?php echo html::dateFormat($v->t_order_d_kibo_noki_date); ?>" class="form-control lcCalendar noki_input" id="t_order_d_kibo_noki_date_<?php echo $i; ?>" no="<?php echo $i; ?>" autocomplete="off">
			</td>
			<td>
				<input type="text" name="t_order_d_seisan_shuryo_date[]" value="<?php echo html::dateFormat($v->t_order_d_seisan_shuryo_date); ?>" class="form-control lcCalendar" id="t_order_d_seisan_shuryo_date_<?php echo $i; ?>" no="<?php echo $i; ?>" autocomplete="off">
			</td>
			<td>
				<input type="number" name="t_order_d_ps[]" value="<?php echo html::e($v->t_order_d_ps); ?>" class="form-control ps_cs_change" id="t_order_d_ps_<?php echo $i; ?>" no="<?php echo $i; ?>">
			</td>
			<td>
				<input type="number" name="t_order_d_cs[]" value="<?php echo html::e($v->t_order_d_cs); ?>" class="form-control ps_cs_change" id="t_order_d_cs_<?php echo $i; ?>" no="<?php echo $i; ?>">
			</td>
			<td>
				<textarea name="t_order_d_note[]" rows="2" class="form-control" style="ime-mode: active;"><?php echo html::e($v->t_order_d_note); ?></textarea>
			</td>
		</tr>

<?php

		}

?>

	</table>
	<div class="form-actions">
		<button type="button" class="btn btn-primary exec" exec="register"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<input type="hidden" name="a" value="">
		<input type="hidden" name="t_order_h_id" value="<?php echo html::e($this->vars["m"]->t_order_h_id); ?>">
		<input type="hidden" name="t_order_h_udatetime" value="<?php echo html::e($this->vars["m"]->t_order_h_udatetime); ?>">
		<input type="hidden" name="t_order_h_kbn" value="1">
<?php if ($this->vars["m"]->t_order_h_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&t_order_h_id=<?php echo $this->vars["m"]->t_order_h_id ?>" class="btn btn-default pull-right"
					onclick="return confirm('このデータを削除します。よろしいですか？')"><span class="glyphicon glyphicon-trash"></span>　削　除　</a>
		-->
<?php } ?>
	</div>
</form>

<script type="text/javascript">

	//メーカーを選択した場合、商品名をセット
	$(document).on("change", ".maker_input", function() {
		var product = ".select_product";

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_client_id" : $("select[name='t_order_h_client_id']").val(),
				"a" : "aj_product_nm_list"
			}
			,success: function(data) {
				var obj = $(product);
				obj.children().remove();
				obj.append($('<option value=""> - - - </option>'));
				for(key in data) {
					obj.append($('<option value="' + data[key].id + '">' + data[key].nm + '</option>'));
				}
			}
		});

		//メーカーidを設定
		$("#t_order_h_client_id").val($("select[name='t_order_h_client_id']").val());

		//メーカープルダウンを非活性
//		$("#t_order_h_client_id").prop("disabled", true);
	});

	//個数・CS数を設定
	$(document).on("change", ".ps_cs_change", function() {
		var t_order_h_client_id = $("#t_order_h_client_id").val();
		var no = $(this).attr("no");
		var ps = $("#t_order_d_ps_" + no).val();
		var cs = $("#t_order_d_cs_" + no).val();
		var product_id = $("#t_order_d_product_id_" + no).val();

		ps_cs_change(t_order_h_client_id, product_id, no, ps, cs);
	});

	//個数・CS数を設定
	function ps_cs_change(t_order_h_client_id, product_id, no, ps, cs)
	{
		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_client_id" : t_order_h_client_id,
				"m_product_id" : product_id,
				"ps" : ps,
				"cs" : cs,
				"a" : "aj_ps_cs_change"
			}
			,success: function(data) {
				if (t_order_h_client_id == "3") {
					//コーチョーの場合
					var val = (data.m_product_iri_su * cs);
					if (val > 0) {
						//すでに値がある場合は何もしない
						if ($("#t_order_d_cs_" + no).val() >= 0) {
							$("#t_order_d_ps_" + no).val(val);
						}
					}

				} else if (t_order_h_client_id == "2") {
					//アイリスプラザの場合
					var val = (ps / data.m_product_iri_su);

					//つめとぎ 20入り またたび付きだけケース数で入力されるので変換
					if (product_id == "26") {
						var val2 = (data.m_product_iri_su * ps);

						//個数の箇所にケース数が入力されるので変換して置き換える
						if (ps > 0) {
							$("#t_order_d_ps_" + no).val(val2);
							$("#t_order_d_cs_" + no).val(ps);
						}
					} else {
						if (val > 0) {
							//すでに値がある場合は何もしない
//							if ($("#t_order_d_cs_" + no).val() <= 0) {
								$("#t_order_d_cs_" + no).val(val);
//							}
						}
					}

				} else {
					//それ以外の場合
					var val = (ps / data.m_product_iri_su);
					if (val > 0) {
						//すでに値がある場合は何もしない
//						if ($("#t_order_d_cs_" + no).val() <= 0) {
							$("#t_order_d_cs_" + no).val(val);
//						}
					}
				}
			}
		});
	}

	//希望納期入力した場合目標生産日を設定
	$(document).on("change", ".noki_input", function() {
		var no = $(this).attr("no");
		var noki_date = $("#t_order_d_kibo_noki_date_" + no).val();

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"t_order_d_kibo_noki_date" : noki_date,
				"a" : "aj_noki_input"
			}
			,success: function(data) {
				$("#t_order_d_seisan_shuryo_date_" + no).val(data.t_order_d_seisan_shuryo_date);
			}
		});
	});

	//商品が変わったら入り数が違う為、ps・csをクリアする
	$(document).on("change", ".product_change", function() {
		var no = $(this).attr("no");
		var ps = $("#t_order_d_ps_" + no).val();
		var cs = $("#t_order_d_cs_" + no).val();

		if (ps > 0) {
			$("#t_order_d_ps_" + no).val(0);
		}
		if (cs > 0) {
			$("#t_order_d_cs_" + no).val(0);
		}
	});

	//メモは登録ボタンを押さなくても更新する
	$(document).on("change", ".order_h_input", function() {
		var t_order_h_id = $("input[name='t_order_h_id']").val();

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_id" : t_order_h_id,

				"t_order_h_note" : $("textarea[name='t_order_h_note']").val(),
				"a" : "aj_order_h_input"
			}
			,success: function(data) {
			}
		});
	});

	//実行ボタン
	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
