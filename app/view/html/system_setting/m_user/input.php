<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->m_user_id) { ?>
	<li class="active"><a href="?a=input&m_user_id=<?php echo $this->vars["m"]->m_user_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
	<li><a href="?a=authority&m_user_id=<?php echo $this->vars["m"]->m_user_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-ok"></span> 権限設定</a></li>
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
		<col style="width:33%">
		<col style="width:17%">
		<col style="">
	</colgroup>
		<tr>
			<th>ユーザーアカウント</th>
			<td>
			<?php if (strlen($this->vars["m"]->m_user_id) == 0) {?>
				<div class="col-sm-3" style="padding-left: 0px;">
					<input type="text" name="m_user_account" value="<?php echo html::e($this->vars["m"]->m_user_account); ?>" class="form-control" id="m_user_account" style="ime-mode: disabled;">
				</div>
			<div id="res_register" style="font-size: 16px; color: red; height: 20px;"></div>
			<?php } else { ?>
			<?php echo html::e($this->vars["m"]->m_user_account); ?>
			<?php } ?>
			</td>
		</tr>
		<tr>
			<th>有効</th>
			<td colspan="3">
				<div class="col-sm-2" style="padding-left: 0px;">
					<select name="m_user_status" class="form-control">
						<?php echo html::options(constant::$statuses, $this->vars["m"]->m_user_status); ?>
					</select>
				</div>
			</td>
		</tr>
		<tr>
			<th>パスワード</th>
			<td colspan="3">
				<div class="col-sm-3" style="padding-left: 0px;">
					<input type="password" name="m_user_password" value="<?php echo html::e($this->vars["m"]->m_user_password); ?>" class="form-control">
				</div>
			</td>
		</tr>
		<tr>
			<th>ユーザー名</th>
			<td colspan="3">
				<div class="col-sm-4" style="padding-left: 0px;">
					<input type="text" name="m_user_name" value="<?php echo html::e($this->vars["m"]->m_user_name); ?>" class="form-control" style="ime-mode: active;">
				</div>
			</td>
		</tr>
		<tr>
			<th>備考</th>
			<td colspan="3"><textarea name="m_user_note" rows="5" cols="80" class="form-control" style="ime-mode: active;"><?php echo html::e($this->vars["m"]->m_user_note); ?></textarea></td>
		</tr>
		<tr>
			<th>登録日</th>
			<td colspan="3"><?php echo html::e($this->vars["m"]->m_user_rdatetime); ?></td>
		</tr>
		<tr>
			<th>更新日</th>
			<td colspan="3"><?php echo html::e($this->vars["m"]->m_user_udatetime); ?></td>
		</tr>
	</table>
	<div class="form-actions">
		<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<input type="hidden" name="m_user_id" value="<?php echo html::e($this->vars["m"]->m_user_id); ?>">
		<input type="hidden" name="a" value="register">
		<input type="hidden" name="m_user_udatetime" value="<?php echo html::e($this->vars["m"]->m_user_udatetime); ?>">
<?php if ($this->vars["m"]->m_user_id) { ?>
		<!-- 一旦消しておく
		<a href="?a=del&m_user_id=<?php echo $this->vars["m"]->m_user_id ?>" class="btn btn-default pull-right"
					onclick="return confirm('このデータを削除します。よろしいですか？')"><span class="glyphicon glyphicon-trash"></span>　削　除　</a>
		-->
<?php } ?>
	</div>
</form>

<script type="text/javascript">
	//ユーザーアカウント
	$(document).on("blur", "#m_user_account", function() {
		$("#res_register").html("");
		if ($("#m_user_account").val() != "") {
			$.ajax({
				type: "POST"
				,url: baseUrl + "/system_setting/m_user"
				,dataType: "json"
				,data: {
					"m_user_account" : $("#m_user_account").val(),
					"a" : "aj_m_user_account_search"
				}
				,success: function(data) {
					if (data.m_user_id) {
						$("#res_register").html("このアカウントは既に使用されています。");
					}
				}
			});
		}
	});
</script>
