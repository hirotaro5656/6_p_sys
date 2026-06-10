<div class="row">
	<div class="col-sm-4 col-sm-offset-4">
		<h2>ログイン</h2>
		<form method="post" action="/login" class="well" id="cLoginForm">
			<div class="form-group">
				<label>ログインID</label>
				<input type="text" name="login_account" class="form-control" style="ime-mode: disabled;" placeholder="ログインID">
			</div>
			<div class="form-group">
				<label>パスワード</label>
				<input type="password" name="login_password" class="form-control" placeholder="パスワード">
			</div>
			<div class="form-group">
				<button type="submit" class="btn btn-primary">ログイン</button>
				<input type="hidden" name="a" value="login">
				<input type="hidden" name="redirect_to" value="<?php echo html::e($this->vars["redirect_to"]); ?>">
			</div>
		</form>
	</div>
</div>
<script>
$(function(){
	$(document).ready(function(){
		$("input[name=login_account]").focus();
	});
});
</script>
