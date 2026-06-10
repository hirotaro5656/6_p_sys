<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->m_names_id) { ?>
	<li class="active"><a href="?a=input&m_names_id=<?php echo $this->vars["m"]->m_names_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } else { ?>
	<li class="active"><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } ?>
</ul>

<form action="" method="post" class=""
			onsubmit="return confirm('登録します。よろしいですか？');">
	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width:17%">
		<col style="">
	</colgroup>
		<tr>
			<th>区分</th>
			<td>
			<?php if (strlen($this->vars["m"]->m_names_id) == 0) {?>
				<div class="col-sm-3">
					<select class="form-control" name="m_names_kbn" id="m_names_kbn">
						<?php echo html::options($this->vars["m_names_kbns_pulldown"], $this->vars["m"]->m_names_kbn); ?>
					</select>
				</div>
			<div id="res_register"></div>
			<?php } else { ?>
			<?php echo html::e($this->vars["m_names_kbns_pulldown"][$this->vars["m"]->m_names_kbn]); ?>
			<?php } ?>
			</td>
		</tr>
		<tr>
			<th>有効</th>
			<td>
				<div class="col-sm-2">
					<select name="m_names_status" class="form-control">
						<?php echo html::options(constant::$statuses, $this->vars["m"]->m_names_status); ?>
					</select>
				</div>
			</td>
		</tr>
		<tr>
			<th>名称</th>
			<td>
				<div class="col-sm-4">
					<input type="text" name="m_names_nm" value="<?php echo html::e($this->vars["m"]->m_names_nm); ?>" class="form-control">
				</div>
			</td>
		</tr>

<?php

		for ($i = 1; $i <= 10; $i++) {
			$_m_names_free_area_nm = "m_names_free_area_". $i;

?>

		<tr class="product">
			<th>フリーエリア<?php echo $i; ?></th>
			<td>
				<div class="col-sm-10">
					<input type="text" name="<?php echo $_m_names_free_area_nm; ?>" value="<?php echo html::e($this->vars["m"]->$_m_names_free_area_nm); ?>" class="form-control">
				</div>
			</td>
		</tr>

<?php

		}

?>

		<tr>
			<th>表示順</th>
			<td>
				<div class="col-sm-1">
					<input type="tel" name="m_names_disp_sort" value="<?php echo html::e($this->vars["m"]->m_names_disp_sort); ?>" class="form-control num">
				</div>
			</td>
		</tr>
		<tr>
			<th>備考</th>
			<td><textarea name="m_names_note" rows="5" cols="80" class="form-control"><?php echo html::e($this->vars["m"]->m_names_note); ?></textarea></td>
		</tr>
		<tr>
			<th>登録日</th>
			<td><?php echo html::e($this->vars["m"]->m_user_rdatetime); ?></td>
		</tr>
		<tr>
			<th>更新日</th>
			<td><?php echo html::e($this->vars["m"]->m_user_udatetime); ?></td>
		</tr>
	</table>
	<div class="form-actions">
		<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<input type="hidden" name="m_names_id" value="<?php echo html::e($this->vars["m"]->m_names_id); ?>">
		<input type="hidden" name="a" value="register">
		<input type="hidden" name="m_names_udatetime" value="<?php echo html::e($this->vars["m"]->m_names_udatetime); ?>">
<?php if ($this->vars["m"]->m_names_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&m_names_id=<?php echo $this->vars["m"]->m_names_id ?>" class="btn btn-default pull-right"
					onclick="return confirm('このデータを削除します。よろしいですか？')"><span class="glyphicon glyphicon-trash"></span>　削　除　</a>
		-->
<?php } ?>
	</div>
</form>

