<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_daily_report_h_id) { ?>
	<li class="active"><a href="?a=input&t_daily_report_h_id=<?php echo $this->vars["m"]->t_daily_report_h_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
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
		<col style="width:40%">
		<col style="width:10%">
		<col style="">
	</colgroup>
		<tr>
			<th>メーカー</th>
			<td>
				<div class="col-sm-12">
				<?php if (strlen($this->vars["m"]->t_daily_report_h_id)) {?>
				<?php echo html::e($this->vars["m_client_list_pulldown"][$this->vars["m"]->t_daily_report_h_client_id]); ?>
				<?php } else { ?>
					<select name="t_daily_report_h_client_id" class="form-control maker_input">
						<option value=""> - - - </option>
						<?php echo html::options($this->vars["m_client_list_pulldown"], $this->vars["m"]->t_daily_report_h_client_id); ?>
					</select>
				<?php } ?>

					<input type="hidden" id="t_daily_report_h_client_id" value="<?php echo $this->vars["m"]->t_daily_report_h_client_id; ?>">
				</div>
			</td>

<?php

			//新規登録時の場合デフォルトで本日をセット
			if (!$this->vars["m"]->t_daily_report_h_id) {
				$_working_date = date("Y-m-d");
			} else {
				$_working_date = $this->vars["m"]->t_daily_report_h_client_working_date;
			}

?>

			<th>作業日</th>
			<td>
				<div class="col-sm-2">
					<input type="text" name="t_daily_report_h_client_working_date" value="<?php echo html::dateFormat($_working_date); ?>" class="form-control lcCalendar">
				</div>
			</td>
		</tr>
		<!-- 一旦非表示 -->
		<tr class="hide">
			<th>ステータス</th>
			<td>
				<div class="col-sm-2">
					<select name="t_daily_report_h_status" class="form-control">
						<?php echo html::options(constant::$statuses, $this->vars["m"]->t_daily_report_h_status); ?>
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
		<col style="width:45%">
		<col style="width: 7%">
		<col style="width:15%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th>&nbsp;</th>
			<th>商品名</th>
			<th>C/S</th>
			<th>ロットNo</th>
			<th>メモ</th>
		</tr>
	</thead>

<?php

		for ($i = 0; $i < 20; $i++) {
			$v = $this->vars["list"][$i];

			//一度入力された在庫情報は変更不可とする。
			$ro = "";
			if ($v->t_daily_report_d_id) {
				$ro = "readonly";
			}

?>

		<tr>
			<td class="center">
				<?php echo $i + 1; ?>
				<input type="hidden" name="t_daily_report_d_id[]" value="<?php echo html::e($v->t_daily_report_d_id); ?>">
			</td>

			<td>
				<div class="col-sm-12">

				<?php

					//一度入力された在庫情報は変更不可とする。
					if ($v->t_daily_report_d_id) {

				?>

					<input type="hidden" name="t_daily_report_d_product_id[]" value="<?php echo $v->t_daily_report_d_product_id; ?>">
					<?php echo html::e($this->vars["m_product_list_pulldown"][$v->t_daily_report_d_product_id]); ?>

				<?php } else { ?>

					<select name="t_daily_report_d_product_id[]" class="form-control select_product" id="t_daily_report_d_product_id_<?php echo $i; ?>" no="<?php echo $i; ?>" <?php echo $ro; ?>>
						<option value=""> - - - </option>
						<?php echo html::options($this->vars["m_product_list_pulldown"], $v->t_daily_report_d_product_id); ?>
					</select>

				<?php

					}

				?>

				</div>
			</td>
			<td>
				<input type="number" name="t_daily_report_d_cs[]" value="<?php echo html::e($v->t_daily_report_d_cs); ?>" class="form-control" id="t_daily_report_d_cs_<?php echo $i; ?>" no="<?php echo $i; ?>" <?php echo $ro; ?>>
			</td>
			<td>
				<input type="text" name="t_daily_report_d_lot_no[]" value="<?php echo html::e($v->t_daily_report_d_lot_no); ?>" class="form-control" id="t_daily_report_d_lot_no_<?php echo $i; ?>" no="<?php echo $i; ?>" <?php echo $ro; ?>>
			</td>
			<td>
				<textarea name="t_daily_report_d_note[]" rows="2" class="form-control" style="ime-mode: active;"><?php echo html::e($v->t_daily_report_d_note); ?></textarea>
			</td>
		</tr>

<?php

		}

?>

	</table>
	<div class="form-actions">
		<button type="button" class="btn btn-primary exec" exec="register"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<input type="hidden" name="a" value="">
		<input type="hidden" name="t_daily_report_h_id" value="<?php echo html::e($this->vars["m"]->t_daily_report_h_id); ?>">
		<input type="hidden" name="t_daily_report_h_udatetime" value="<?php echo html::e($this->vars["m"]->t_daily_report_h_udatetime); ?>">
		<input type="hidden" name="t_daily_report_h_kbn" value="1">
<?php if ($this->vars["m"]->t_daily_report_h_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&t_daily_report_h_id=<?php echo $this->vars["m"]->t_daily_report_h_id ?>" class="btn btn-default pull-right"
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
				"t_order_h_client_id" : $("select[name='t_daily_report_h_client_id']").val(),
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
		$("#t_daily_report_h_client_id").val($("select[name='t_daily_report_h_client_id']").val());
	});

	//実行ボタン
	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
