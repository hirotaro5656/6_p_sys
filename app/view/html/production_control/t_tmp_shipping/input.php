<ul class="nav nav-tabs">
	<li><a href="?a=execute<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_tmp_shipping_h_id) { ?>
	<li class="active"><a href="?a=input&t_tmp_shipping_h_id=<?php echo $this->vars["m"]->t_tmp_shipping_h_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } else { ?>
	<li class="active"><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } ?>
</ul>

<!--<form action="" method="post" class="" id="form1"
			onsubmit="return confirm('登録します。よろしいですか？');">
-->

<?php

		//確定済みの場合は諸々機能させない
		if ($this->vars["m"]->t_tmp_shipping_h_status) {
			$disabled = 'disabled="disabled"';
		}

?>

<form action="" method="post" class="" id="form1">
	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width:10%">
		<col style="">
	</colgroup>
		<tr>
			<th>メーカー</th>
			<td>
				<div class="col-sm-2">
				<?php if (strlen($this->vars["m"]->t_tmp_shipping_h_id)) {?>
				<?php echo html::e($this->vars["m_client_list_pulldown"][$this->vars["m"]->t_tmp_shipping_h_client_id]); ?>
				<?php } else { ?>
					<select name="t_tmp_shipping_h_client_id" class="form-control maker_input">
						<option value=""> - - - </option>
						<?php echo html::options($this->vars["m_client_list_pulldown"], $this->vars["m"]->t_tmp_shipping_h_client_id); ?>
					</select>
				<?php } ?>

					<input type="hidden" id="t_tmp_shipping_h_client_id" value="<?php echo $this->vars["m"]->t_tmp_shipping_h_client_id; ?>">
				</div>
			</td>
		</tr>
		<tr>
			<th>納品日</th>
			<td>
				<div class="col-sm-2">
					<input type="text" name="t_tmp_shipping_h_delivery_date" value="<?php echo html::dateFormat($this->vars["m"]->t_tmp_shipping_h_delivery_date); ?>" class="form-control lcCalendar" <?php echo $disabled; ?>>
				</div>
			</td>
		</tr>
	</table>

<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>
	<div class="form-actions" style="margin-bottom: 16px;">
		<button type="button" class="btn btn-primary exec" exec="register" <?php echo $disabled; ?>><span class="glyphicon glyphicon-pencil"></span>　仮　登　録　</button>
	</div>

	<table class="table table-bordered">
		<colgroup>
			<col style="width: 20%;" />
			<col style="width:  8%;" />
			<col style="width:  8%;" />
			<col style="width:  8%;" />
			<col style="width:  8%;" />
			<col style="width:  8%;" />
			<col style="" />
		</colgroup>
		<thead>
			<tr>
				<th class="center">商品名</th>
				<th class="center">ロットNo</th>
				<th class="center">実在個数</th>
				<th class="center">出荷数</th>
				<th class="center">残在庫数</th>
				<th class="center">備考</th>
			</tr>
		</thead>
		<tbody>

<?php

		$cnt = 0;
		$cn = 0;

		//入力された仮出荷数を設定
		$_d_cs = array();
		if (is_array($this->vars["tmp_shipping_list"])) {
			foreach ($this->vars["tmp_shipping_list"] as $k => $v) {
				$_d_cs[$v->t_tmp_shipping_d_product_stock_history_id] = $v->t_tmp_shipping_d_cs;
				$_d_note[$v->t_tmp_shipping_d_product_stock_history_id] = $v->t_tmp_shipping_d_note;
			}
		}

		foreach ($this->vars["list"] as $v) {
			$cnt++;

?>

		<tr <?php echo constant::$list_bg_color[$cn]; ?>>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $v->product_cnt; ?>"><?php echo html::e($v->m_product_abbreviation); ?></td>

<?php

			}

?>

			<td><?php echo html::e($v->t_product_stock_history_lot_no); ?></td>
			<td class="right"><?php echo html::e($v->t_product_stock_history_cs); ?> c/s</td>
			<td class="right">
				<input type="number" name="t_tmp_shipping_d_cs[<?php echo $v->t_product_stock_history_id; ?>]" value="<?php echo html::e($_d_cs[$v->t_product_stock_history_id]); ?>" class="form-control cs_change" stock_id="<?php echo $v->t_product_stock_history_id; ?>" stock_cs="<?php echo $v->t_product_stock_history_cs; ?>" tmp_d_id="<?php echo $v->t_tmp_shipping_d_id; ?>" <?php echo $disabled; ?>>
			</td>
			<td class="right" id="zan_<?php echo $v->t_product_stock_history_id; ?>">

<?php

			if (!$this->vars["m"]->t_tmp_shipping_h_status) {

?>

				<?php echo html::e($v->t_product_stock_history_cs - $_d_cs[$v->t_product_stock_history_id]); ?>

<?php

			}

?>

			</td>
			<td>
				<textarea name="t_tmp_shipping_d_note[<?php echo $v->t_product_stock_history_id; ?>]" rows="2" class="form-control" style="ime-mode: active;" <?php echo $disabled; ?>><?php echo html::e($_d_note[$v->t_product_stock_history_id]); ?></textarea>
			</td>


		</tr>

<?php

			//生産商品が切り替わった場合初期化
			if ($cnt == $v->product_cnt) {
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

	<div class="form-actions">
		<button type="button" class="btn btn-primary exec" exec="register" <?php echo $disabled; ?>><span class="glyphicon glyphicon-pencil"></span>　仮　登　録　</button>

<?php

		if (($this->vars["m"]->t_tmp_shipping_h_status) && ($this->user->m_user_id == 1)) {

?>

		<button type="button" class="btn btn-warning exec" exec="sashimodoshi"><span class="glyphicon glyphicon-wrench"></span>　差し戻し　</button>

<?php

		}

?>

<?php if ($this->vars["m"]->t_order_h_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&t_order_h_id=<?php echo $this->vars["m"]->t_order_h_id ?>" class="btn btn-default pull-right"
					onclick="return confirm('このデータを削除します。よろしいですか？')"><span class="glyphicon glyphicon-trash"></span>　削　除　</a>
		-->
<?php } ?>
	</div>

<?php

	} else {
		echo "<p>対象はありません。</p>";
	}

?>

		<input type="hidden" name="a" value="">
		<input type="hidden" name="t_tmp_shipping_h_id" value="<?php echo html::e($this->vars["m"]->t_tmp_shipping_h_id); ?>">
		<input type="hidden" name="t_tmp_shipping_h_udatetime" value="<?php echo html::e($this->vars["m"]->t_tmp_shipping_h_udatetime); ?>">
</form>

<script type="text/javascript">
	//メーカーを選択した場合、商品名をセット
	$(document).on("change", ".maker_input", function() {
		$("input[name=a]").val("new_input");
		$("#form1").submit();
	});

	//残在庫数を計算
	$(document).on("change", ".cs_change", function() {
		var stock_id = $(this).attr("stock_id");	//実在庫id
		var stock_cs = $(this).attr("stock_cs");	//実在個数
		var tmp_d_id = $(this).attr("tmp_d_id");	//仮出荷明細id

		var zan = stock_cs - $(this).val();

		$("#zan_" + stock_id).html(zan);
	});

	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});
</script>
