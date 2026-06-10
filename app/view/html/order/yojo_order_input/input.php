<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>&t_order_h_status=1&t_order_h_kbn=2"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_order_h_id) { ?>
	<li class="active"><a href="?a=input&t_order_h_id=<?php echo $this->vars["m"]->t_order_h_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } else { ?>
	<li class="active"><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } ?>
</ul>

<form action="" method="post" class="" id="form1"
			onsubmit="return confirm('登録します。よろしいですか？');" enctype="multipart/form-data">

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
			<th>注文番号</th>
			<td>
				<div class="col-sm-2">
					<input type="text" name="t_order_h_order_no" value="<?php echo html::e($this->vars["m"]->t_order_h_order_no); ?>" class="form-control">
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
		<!-- tr>
			<th>生産工場</th>
			<td>
				<div class="col-sm-2">
					<select name="t_order_h_production_factory_id" class="form-control">
						<option value=""> - - - </option>
						<?php echo html::options(constant::$production_factory_kbn, $this->vars["m"]->t_order_h_production_factory_id); ?>
					</select>
				</div>
			</td>
		</tr -->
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

		<?php

			//PDF保存フォルダ
			$tmp_dir = cns_yojo_pdf_path. "/";

			//注文書原本
			$fn_org = $tmp_dir. $this->vars["m"]->t_order_h_id. "_org.pdf";

			//メール送信済
			$disabled_org = "";
			if ($this->vars["meta_h_list"]["yojo_org_mail_send"] == "1") {
				$disabled_org = 'disabled="disabled"';
			}

			//ReFAX用注文書
			$fn_re = $tmp_dir. $this->vars["m"]->t_order_h_id. "_re.pdf";

			//メール送信済
			$disabled_re = "";
			if ($this->vars["meta_h_list"]["yojo_re_mail_send"] == "1") {
				$disabled_re = 'disabled="disabled"';
			}

		?>

		<tr id="jtchd">
			<th>ジューテック注文書</th>
			<td>
				<div class="col-sm-3">
					<div class="col-sm-12">
						注文部署
						<select name="t_order_h_division_id" class="form-control select_division" id="t_order_h_division_id">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_names_division_list_pulldown"], $this->vars["m"]->t_order_h_division_id); ?>
						</select>
					</div>
				</div>
				<div class="col-sm-6">
					<div class="col-sm-12">
						送り先
						<select name="t_order_h_destination_id" class="form-control select_destination" id="t_order_h_destination_id">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_names_destination_list_pulldown"], $this->vars["m"]->t_order_h_destination_id); ?>
						</select>
					</div>
				</div>

				<br><br><br>

				<div class="col-sm-12">
					<div class="col-sm-2">
						<input type="file" name="upfile" />
					</div>
				</div>

				<br><br>

				<div class="col-sm-4">

					<?php if (file_exists($fn_org)) {?>

					<input type="button" class="btn btn-link pdf_display" exec="_org" value="注文書 表示">

						<?php

							//注文書原本
					 		switch ($this->vars["meta_h_list"]["yojo_org_mail_send"]) {
								case "0":		//未送信
								case "1":		//送信済

						?>

					<button type="button" id="mail_send_org" class="btn btn-warning mail_send" exec="_org" <?php echo $disabled_org; ?>><span class="glyphicon glyphicon-send"></span>　送　信　</button>

						<?php

									break;
								default:

							} ?>

					<?php } ?>

				</div>
				<div class="col-sm-12">

					<?php if (file_exists($fn_re)) {?>

					<input type="button" class="btn btn-link pdf_display" exec="_re" value="ReFAX用注文書 表示">

						<?php

							//ReFAX用注文書
					 		switch ($this->vars["meta_h_list"]["yojo_re_mail_send"]) {
								case "0":		//未送信
								case "1":		//送信済

						?>

					<!--
					<button type="button" id="mail_send_re" class="btn btn-warning mail_send" exec="_re" <?php echo $disabled_re; ?>><span class="glyphicon glyphicon-send"></span>　送　信　</button>
					-->

						<?php

									break;
								default:

							} ?>

					<?php } ?>

				</div>

					<?php

						//コピー用文字列を生成
						$copy_val = "";
						if (is_array($this->vars["list"]) && count($this->vars["list"])) {
							foreach ($this->vars["list"] as $_v) {
								$copy_val .= $_v->t_order_h_order_no. "		"
										  . $_v->t_order_d_kibo_noki_date. "	"
										  . $_v->t_order_h_destination_id. "	"
										  . $this->vars["m_names_division_list_disp_pulldown"][$_v->t_order_h_division_id]. "	"
										  . $_v->t_order_d_ps. "	"
										  . $_v->t_order_d_unit_price. "\n";
							}
						}

					?>
				<div class="col-sm-4">
					<textarea rows="3" cols="80" class="form-control" disabled><?php echo html::e($copy_val); ?></textarea>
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
		<col style="width: 5%">
		<col style="width: 5%">
		<col style="width: 5%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th>&nbsp;</th>
			<th>商品名</th>
			<th>納品日</th>
			<th>個数</th>
			<th>C/S</th>
			<th>単価</th>
			<th>メモ</th>
		</tr>
	</thead>

<?php

		//基本的に1注文とする
		//駆け込み注文で同一注番で納品日をずらして来ることがある。
		$order_cnt = 3;

		for ($i = 0; $i < $order_cnt; $i++) {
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
				<input type="number" name="t_order_d_ps[]" value="<?php echo html::e($v->t_order_d_ps); ?>" class="form-control ps_cs_change" id="t_order_d_ps_<?php echo $i; ?>" no="<?php echo $i; ?>">
			</td>
			<td>
				<input type="number" name="t_order_d_cs[]" value="<?php echo html::e($v->t_order_d_cs); ?>" class="form-control ps_cs_change" id="t_order_d_cs_<?php echo $i; ?>" no="<?php echo $i; ?>">
			</td>
			<td>
				<input type="number" name="t_order_d_unit_price[]" value="<?php echo html::e($v->t_order_d_unit_price); ?>" class="form-control" id="t_order_d_unit_price_<?php echo $i; ?>" no="<?php echo $i; ?>">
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
		<input type="hidden" name="t_order_h_kbn" value="2">
<?php if ($this->vars["m"]->t_order_h_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&t_order_h_id=<?php echo $this->vars["m"]->t_order_h_id ?>" class="btn btn-default pull-right"
					onclick="return confirm('このデータを削除します。よろしいですか？')"><span class="glyphicon glyphicon-trash"></span>　削　除　</a>
		-->
<?php } ?>
	</div>
</form>

<script type="text/javascript">
	$(document).ready(function(){
		change_display(String(<?php echo $this->vars["m"]->t_order_h_client_id; ?>));
	});

	//メーカーを選択した場合、商品名をセット
	$(document).on("change", ".maker_input", function() {
		var product = ".select_product";
		var division = ".select_division";
		var t_order_h_client_id = $("select[name='t_order_h_client_id']").val();

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_client_id" : t_order_h_client_id,
				"a" : "aj_product_abbreviation_list"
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
		$("#t_order_h_client_id").val(t_order_h_client_id);

		//メーカー毎のエリアを設定
		change_display(t_order_h_client_id);

		//注文部署プルダウンを生成
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_yojo_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_client_id" : "yojo_" + t_order_h_client_id,
				"a" : "aj_division_list"
			}
			,success: function(data) {
				var obj = $(division);
				obj.children().remove();
				obj.append($('<option value=""> - - - </option>'));
				for(key in data) {
					obj.append($('<option value="' + data[key].id + '">' + data[key].nm + '</option>'));
				}
			}
		});
	});

	//注文部署を変更した際、送り先プルダウンを生成
	$(document).on("change", ".select_division", function() {
		var destination = ".select_destination";
		var t_order_h_client_id = $("#t_order_h_client_id").val();
		var t_order_h_division_id = $("select[name='t_order_h_division_id']").val();

		//注文部署プルダウンを生成
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_yojo_order_input"
			,dataType: "json"
			,data: {
				"t_order_h_client_id" : "yojo_" + t_order_h_client_id + "_send",
				"t_order_h_division_id" : t_order_h_division_id,
				"a" : "aj_destination_list"
			}
			,success: function(data) {
				var obj = $(destination);
				obj.children().remove();
				obj.append($('<option value=""> - - - </option>'));
				for(key in data) {
					obj.append($('<option value="' + data[key].id + '">' + data[key].nm + '</option>'));
				}
			}
		});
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
					var val = (ps / data.m_product_iri_su);
					if (val > 0) {
						//すでに値がある場合は何もしない
						$("#t_order_d_cs_" + no).val(val);
					}
			}
		});
	}

	//送り先を選択したら商品をセットする
	$(document).on("change", ".select_destination", function() {
		//1つ目の商品をセットする
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_yojo_order_input"
			,dataType: "json"
			,data: {
				"m_names_id" : $("#t_order_h_destination_id").val(),
				"a" : "aj_destination_product"
			}
			,success: function(data) {
				$("#t_order_d_product_id_0").val(data.m_names_free_area_8);
				 $(".product_change").change();
			}
		});
	});

	//商品が変わったら入り数が違う為、ps・cs・単価をクリアする
	$(document).on("change", ".product_change", function() {
		var no = $(this).attr("no");

		var ps = $("#t_order_d_ps_" + no).val();
		var cs = $("#t_order_d_cs_" + no).val();
		var product_id = $("#t_order_d_product_id_" + no).val();

		if (ps > 0) {
			$("#t_order_d_ps_" + no).val(0);
		}
		if (cs > 0) {
			$("#t_order_d_cs_" + no).val(0);
		}

		//単価は商品毎に違う
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_maker_order_input"
			,dataType: "json"
			,data: {
				"m_product_id" : product_id,
				"a" : "aj_ps_cs_change"
			}
			,success: function(data) {
				var val = parseInt(data.m_product_unit_price);
				$("#t_order_d_unit_price_" + no).val(val);
			}
		});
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

	//入力エリアを全て消す
	function zenbu_kesu() {
		$("#jtchd").hide();
	}

	//機能が増えた場合はここをメンテナンスしていく-------------------------------------------------
	function change_display(no) {
		//画面の入力エリアを消す
		zenbu_kesu();

		//タイプ毎に入力エリアを設定
		switch (no) {
			//ジューテック
			case "7":
				$("#jtchd").show();
				break;
		}
	}

	//PDF表示ボタン
	$(document).on("click", ".pdf_display", function() {
		window.open(baseUrl + '/order/yojo_order_input?a=pdf_display&t_order_h_id=<?php echo html::e($this->vars["m"]->t_order_h_id); ?>&pdf_kbn=' + $(this).attr("exec"), '_blank');
	});

	//メール送信
	$(document).on("click", ".mail_send", function() {
		var hid = "<?php echo html::e($this->vars["m"]->t_order_h_id); ?>";
		var cid = "<?php echo $this->vars["m"]->t_order_h_client_id; ?>";
		var mail_send_kbn = "mail_send" + $(this).attr("exec");

		//情報を更新
		$.ajax({
			type: "POST"
			,url: baseUrl + "/order/aj_yojo_order_input"
			,dataType: "json"
			,data: {
				"hid" : hid,
				"cid" : cid,
				"pdf_kbn" : $(this).attr("exec"),
				"a" : "aj_mail_send"
			}
			,success: function(data) {
				$("#" + mail_send_kbn).prop("disabled", true);

				//エラーがあった場合はメッセージを表示
				if (data.errors.length > 0) {
					alert(data.errors.join("\n"));
				} else {
					alert(data.messages.join("\n"));

					//送信ボタンを非活性にする
					$("#mail_send" + $(this).attr("exec")).prop("disabled", true);
				}
			}
		});
	});

	//実行ボタン
	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
