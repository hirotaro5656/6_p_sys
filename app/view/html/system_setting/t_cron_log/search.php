<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-4">
						<label>実行バッチ</label>
						<select name="t_cron_log_kbn" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$t_cron_log_kbn, $this->request["t_cron_log_kbn"]); ?>
						</select>
					</div>
					<div class="col-sm-4">
						<label>実行結果</label>
						<select name="t_cron_log_kekka" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$t_cron_log_kekka, $this->request["t_cron_log_kekka"]); ?>
						</select>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-3">
						<label>実行日時</label>
						<input type="text" name="t_cron_log_rdate" value="<?php echo html::e($this->request["t_cron_log_rdate"]) ?>" class="form-control lcCalendar" style="ime-mode: disabled;">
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

	<table class="table table-bordered table-hover">
		<colgroup>
			<col style="width:  7%;" />
			<col style="width:  6%;" />
			<col style="width: 18%;" />
			<col style="width: 11%;" />
			<col style="width: 11%;" />
			<col style="width:  6%;" />
			<col style="width: 41%;" />
		</colgroup>
		<thead>
			<tr>
				<th>詳細</th>
				<th><a href="?<?php echo html::bq($this->request, array('a' => 'search', 'order' => 1, 'link' => 1)); ?>">ID</a></th>
				<th>実行バッチ</th>
				<th>開始</th>
				<th>終了</th>
				<th>実行結果</th>
				<th>内容</th>
			</tr>
		</thead>
		<tbody>

<?php

		foreach ($this->vars["list"] as $v) {
			$kekka_ng = "";
			if (!$v->t_cron_log_kekka) {
				$kekka_ng = 'class="bg-danger"';
			}

?>
		<tr <?php echo $kekka_ng; ?>>
			<td><a href="?a=detail&t_cron_log_id=<?php echo $v->t_cron_log_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> 詳細</a></td>
			<td><?php echo html::e($v->t_cron_log_id); ?></td>
			<td><?php echo constant::$t_cron_log_kbn[$v->t_cron_log_kbn] ?></td>
			<td><?php echo html::e($v->t_cron_log_start_datetime); ?></td>
			<td><?php echo html::e($v->t_cron_log_end_datetime); ?></td>
			<td><?php echo constant::$t_cron_log_kekka[$v->t_cron_log_kekka] ?></td>
			<td><?php echo html::e($v->t_cron_log_memo); ?></td>
		</tr>

<?php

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
