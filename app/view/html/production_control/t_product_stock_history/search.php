<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-2">
						<label>メーカー</label>
						<select name="m_product_client_id" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_client_list_pulldown"], $this->request["m_product_client_id"]); ?>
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
						<button type="submit" class="btn btn-primary fat-btn" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="search">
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
			<col style="width: 40%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 10%;" />
		</colgroup>
		<thead>
			<tr>
				<th class="center">商品名</th>
				<th class="center">ロットNo</th>
				<th class="center">PS数</th>
				<th class="center">単価</th>
				<th class="center">合計単価</th>
				<th class="center">在庫数</th>
				<th class="center">合計在庫数</th>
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

			<td rowspan="<?php echo $v->product_cnt; ?>"><?php echo html::e($v->m_product_abbreviation); ?></td>

<?php

			}

			$alert = "";
			if ($v->t_product_stock_history_cs < 0) {
				$alert = "alert-danger";
			}

?>

			<td><?php echo html::e($v->t_product_stock_history_lot_no); ?></td>
			<td class="right"><div class="<?php echo $alert; ?>"><?php echo number_format($v->t_product_stock_history_cs * $v->m_product_iri_su); ?> ps</div></td>
			<td class="right"><div class="<?php echo $alert; ?>"><?php echo number_format($v->m_product_unit_price, 2); ?> 円</div></td>
			<td class="right"><div class="<?php echo $alert; ?>"><?php echo number_format($v->t_product_stock_history_cs * $v->m_product_iri_su * $v->m_product_unit_price); ?> 円</div></td>
			<td class="right"><div class="<?php echo $alert; ?>"><?php echo number_format($v->t_product_stock_history_cs); ?> c/s</div></td>

<?php

			if ($cnt == 1) {

?>

			<td class="right" rowspan="<?php echo $v->product_cnt; ?>" style="vertical-align: middle;"><?php echo html::e($v->smr_t_product_stock_history_cs); ?> c/s</td>

<?php

			}

?>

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
</div>

<?php

	} else {
		echo "<p>対象はありません。</p>";
	}

?>
