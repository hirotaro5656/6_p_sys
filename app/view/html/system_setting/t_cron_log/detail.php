<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_cron_log_id) {?>
	<li class="active"><a href="?a=detail&t_cron_log_id=<?php echo $this->vars["m"]->t_cron_log_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-file"></span> 詳細</a></li>
<?php } ?>
</ul>

<div class="panel-body">
	<table class="table table-bordered table-striped">
		<colgroup>
			<col style="width:17%">
			<col style="">
		</colgroup>
		<tr>
			<th>ID</th>
			<td><?php echo $this->vars["m"]->t_cron_log_id; ?></td>
		</tr>
		<tr>
			<th>実行バッチ</th>
			<td><?php echo constant::$t_cron_log_kbn[$this->vars["m"]->t_cron_log_kbn]; ?></td>
		</tr>
		<tr>
			<th>開始</th>
			<td><?php echo html::e($this->vars["m"]->t_cron_log_start_datetime); ?></td>
		</tr>
		<tr>
			<th>終了</th>
			<td><?php echo html::e($this->vars["m"]->t_cron_log_end_datetime); ?></td>
		</tr>
		<tr>
			<th>実行結果</th>
			<td><?php echo constant::$t_cron_log_kekka[$this->vars["m"]->t_cron_log_kekka]; ?></td>
		</tr>
		<tr>
			<th>メモ</th>
			<td><?php echo nl2br($this->vars["m"]->t_cron_log_memo); ?></td>
		</tr>
	</table>
</div>