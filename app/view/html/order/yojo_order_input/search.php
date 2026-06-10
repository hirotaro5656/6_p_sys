<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-1">
						<label>ステータス</label>
						<select name="t_order_h_status" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$statuses, $this->request["t_order_h_status"]); ?>
						</select>
					</div>
					<div class="col-sm-2">
						<label>メーカー</label>
						<select name="t_order_h_client_id" class="form-control maker_input">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_client_list_pulldown"], $this->request["t_order_h_client_id"]); ?>
						</select>
					</div>
					<div class="col-sm-2">
						<label>注文番号</label>
						<input type="text" name="t_order_h_order_no" value="<?php echo html::e($this->request["t_order_h_order_no"]); ?>" class="form-control" style="ime-mode: disabled;">
					</div>

					<div class="col-sm-3">
						<label>注文部署</label>
						<select name="t_order_h_division_id" class="form-control select_division">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_names_list_pulldown"], $this->request["t_order_h_division_id"]); ?>
						</select>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-4">
						<div class="form-inline">
							<label>発行日</label><br>
							<input type="text" name="t_order_h_issue_date_from" value="<?php echo html::e($this->request["t_order_h_issue_date_from"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">～
							<input type="text" name="t_order_h_issue_date_to" value="<?php echo html::e($this->request["t_order_h_issue_date_to"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">
						</div>
					</div>
					<div class="col-sm-4">
						<div class="form-inline">
							<label>納品日</label><br>
							<input type="text" name="t_order_d_kibo_noki_date_from" value="<?php echo html::e($this->request["t_order_d_kibo_noki_date_from"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">～
							<input type="text" name="t_order_d_kibo_noki_date_to" value="<?php echo html::e($this->request["t_order_d_kibo_noki_date_to"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;" autocomplete="off">
						</div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-sm-6 form-inline">
						表示件数 <input type="text" name="limit" value="<?php echo html::e($this->request["limit"]); ?>" class="form-control num" style="width:5em; ime-mode: disabled;" maxlength="4">
					</div>
					<div class="col-sm-6 text-right">
						<div class="btn-group">
							<button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
								<span class="glyphicon glyphicon-search"></span>ジューテック
								<span class="caret"></span>
							</button>
							<ul class="dropdown-menu" role="menu">
								<li role="presentation"><a role="menuitem" tabindex="-1" href="?a=j_search&month=kongetu">今月納品</a></li>
								<li role="presentation"><a role="menuitem" tabindex="-1" href="?a=j_search&month=honjitu">本日注文</a></li>
								<li role="presentation"><a role="menuitem" tabindex="-1" href="?a=j_search&month=sengetu">先月納品</a></li>
							</ul>
						</div>
						<button type="button" onclick="clearSearchForm();" class="btn btn-default">条件クリア</button>
						<button type="button" class="btn btn-primary fat-btn btn_click" a="search" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="">
						<input type="hidden" name="t_order_h_kbn" value="2">
					</div>
				</div>
			</div>
		</div>
		<div class="alert alert-info text-center" role="alert"><p class="lead"><strong>合計枚数：<?php echo $this->vars["m"]->total_t_order_d_ps; ?>枚</strong></p></div>
	</form>
</div>

<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>

<div class="cResultList">

	<?php echo html::pageInfo($this->vars["m"]); ?>
	<?php echo html::pager($this->vars["m"], $this->request); ?>

	<table class="table table-bordered">
		<colgroup>
			<col style="width:  4%;" />
			<col style="width:  8%;" />
			<col style="width:  8%;" />
			<col style="width:  4%;" />
			<col style="width: 10%;" />
			<col style="width: 20%;" />
			<col style="width:  5%;" />
			<col style="width: 10%;" />
			<col style="width: 26%;" />
		</colgroup>
		<thead>
			<tr>
				<th>No</th>
				<th>メーカー</th>
				<th>注文者</th>
				<th>注文番号</th>
				<th>発行日</th>
				<th>商品名</th>
				<th>枚数</th>
				<th>納品日</th>
				<th>メモ</th>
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

			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><a href="?a=input&t_order_h_id=<?php echo $v->t_order_h_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> <?php echo $v->t_order_h_id ?></a></td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>">
				<?php echo html::e($v->m_client_nm) ?>
			</td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>">
				<?php echo html::e($v->division_names) ?>
			</td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><?php echo html::e($v->t_order_h_order_no); ?></td>
			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><?php echo html::dateFormat($v->t_order_h_issue_date, "Y年m月d日") ?></td>

<?php

			}

?>

			<td><?php echo html::e(mb_substr($v->m_product_abbreviation, 0,12)); ?></td>
			<td class="right"><?php echo html::nf($v->t_order_d_ps); ?></td>
			<td><?php echo html::dateFormat($v->t_order_d_kibo_noki_date, "Y年m月d日"); ?></td>

<?php

			if ($cnt == 1) {
				$note = "";
				if ($v->t_order_h_client_id == "7") {
					//ジューテックの場合のみメール送信情報を表示
					//未送信のみ表示
					if (!$this->vars["yojo_org_mail_send_ids"][$v->t_order_h_id]) {
						$note .= "未送信\n";
					}
				}
				$note .= $v->t_order_h_note;

?>

			<td rowspan="<?php echo $v->t_order_h_d_cnt; ?>"><?php echo nl2br(html::e($note)) ?></td>

<?php

			}

?>

		</tr>

<?php

			//注文が切り替わった場合初期化
			if ($cnt == $v->t_order_h_d_cnt) {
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
<script>
$(function(){
	$(document).on("click", ".btn_click", function() {
		//養生のみ
		$("input[name=t_order_h_kbn]").val("2");

		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
	});

	//メーカーを選択した場合、商品名をセット
	$(document).on("change", ".maker_input", function() {
		var product = ".select_product";
		var division = ".select_division";
		var t_order_h_client_id = $("select[name='t_order_h_client_id']").val();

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
});
</script>
