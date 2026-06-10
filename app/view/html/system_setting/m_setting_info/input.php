<form action="" method="post" class=""
			onsubmit="return confirm('登録します。よろしいですか？');">

	<div class="clearfix">
		<div class="panel panel-info">
			<div class="panel-heading">
				設定情報
			</div>
			<div class="panel-body">
				<table class="table table-striped">

<?php

				foreach ($this->vars["list"] as $k => $v) {

?>
					<tr>
						<td>
							<input type="hidden" name="m_setting_info_id[]" value="<?php echo html::e($v->m_setting_info_id); ?>" />
							<input type="hidden" name="m_setting_info_memo[]" value="<?php echo html::e($v->m_setting_info_memo); ?>" />
							<b><?php echo nl2br(html::e($v->m_setting_info_memo)); ?></b><br>
							<input type="text" name="m_setting_info_value[]" value="<?php echo html::e($v->m_setting_info_value); ?>" class="form-control" />
						</td>
					</tr>
<?php

	}

?>
				</table>
			</div><!--.panel-body-->
		</div><!--.panel-->
	</div>

<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>

	<div class="form-actions">
		<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<input type="hidden" name="a" value="register">
	</div>

<?php } ?>

</form>
