<ul class="nav nav-tabs">
	<li class="active"><a href="#changepassword" data-toggle="tab">パスワード変更</a></li>
	<!--
	<li><a href="#changedata" data-toggle="tab">登録情報変更</a></li>
	-->
</ul>

<div class="tab-content">
	<div class="tab-pane active" id="changepassword">
		<form action="" method="post" class="form-inline"
					onsubmit="return confirm('登録します。よろしいですか？');">
		 	<div class="row">
				<div class="col-sm-6">
					<table class="table table-bordered">
						<tr>
							<th>現在のパスワード</th>
							<td><input type="password" name="current_password" value="" class="form-control"></td>
						</tr>
						<tr>
							<th>新しいパスワード</th>
							<td><input type="password" name="new_password" value="" class="form-control"></td>
						</tr>
						<tr>
							<th>新しいパスワード（確認）</th>
							<td><input type="password" name="verify_password" value="" class="form-control"></td>
						</tr>
					</table>
				</div>
			</div>
			<div class="form-actions">
				<button type="submit" class="btn btn-lg btn-primary">パスワードを変更する</button>
				<input type="hidden" name="a" value="changepassword">
			</div>
		</form>
	</div>
	<!--
	<div class="tab-pane" id="changedata">
		<form action="" method="post" class="form-inline"
					onsubmit="return confirm('登録します。よろしいですか？');">
			<p>[<?php echo html::e($this->user->id) ?>] <?php echo html::e($this->user->m_user_account) ?> / <?php echo html::e($this->user->m_user_kaiin_name) ?> さんの個人設定</p>
		</form>
	</div>
	-->
</div>
