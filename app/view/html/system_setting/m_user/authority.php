<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->m_user_id) {?>
	<li><a href="?a=input&m_user_id=<?php echo $this->vars["m"]->m_user_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li class="active"><a href="?a=authority&m_user_id=<?php echo $this->vars["m"]->m_user_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-ok"></span> 権限設定</a></li>
<?php } ?>
</ul>

<div class="panel-body">
	<form action="" method="post" onsubmit="return confirm('登録します。よろしいですか？');">
		<p>使用を許可する機能のチェックボックスにチェックを入れて「登録する」ボタンをクリックします。</p>
		<table class="table table-bordered" style="width: 60%;">
			<colgroup>
				<col style="width:10%;">
				<col style="width:20%;">
				<col style="width:10%;">
				<col style="width:20%;">
			</colgroup>
			<tbody>
				<tr>
					<th>氏名</th>
					<td><?php echo html::e($this->vars["m"]->m_user_name); ?></td>
					<th>ユーザーアカウント</th>
					<td><?php echo html::e($this->vars["m"]->m_user_account); ?></td>
				</tr>
			</tbody>
		</table>

		<table class="table table-bordered table-striped" style="width: 60%">
			<colgroup>
				<col style="width:30%;">
				<col style="">
			</colgroup>
			<tbody>

<?php

	$t = array();
	if ($this->vars["m"]->trn_authorities && is_array($this->vars["m"]->trn_authorities)) {
		foreach ($this->vars["m"]->trn_authorities as $v) {
			$t[] = $v["t_authority_aco"];
		}
	}

	if ($this->vars["m_authorities"] && is_array($this->vars["m_authorities"])) {
		foreach ($this->vars["m_authorities"] as $k => $v) {
			//管理者のみ操作できる画面は表示させない
			if ($v->m_authority_admin_disp_flg == "0") {

?>

				<tr>
					<th style="text-align:right;"><?php echo html::e($v->m_authority_name ? $v->m_authority_name : $v->m_authority_id); ?></th>
					<td><?php

						if ($v->m_authority_is_dir == "1") {
							echo "（機能グループ）";
						} else if ($v->m_authority_access_flg == "1") {
							echo '<label><input type="checkbox" name="acos[]" value="'. html::e($v->m_authority_id). '" '. (in_array($v->m_authority_id, $t) ? 'checked="checked"' : ''). '>';
							echo " 使用を許可する</label>";
						} else {
							echo "使用可";
						}

?>
					</td>
				</tr>

<?php

			}
		}
	}

?>

			</tbody>
		</table>
		<div class="form-actions">
			<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil">　登　録　</button>
			<input type="hidden" name="a" value="authority_r">
			<input type="hidden" name="m_user_id" value="<?php echo html::e($this->vars["m"]->m_user_id); ?>">
		</div>
	</div>
</form>
