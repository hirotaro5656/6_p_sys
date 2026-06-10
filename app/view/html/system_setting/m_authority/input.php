<!-- p class="text-right">
	<button class="btn btn-info js-toggle" data-target=".alert-info"><span class="glyphicon glyphicon-question-sign"></span> ヘルプ</button>
</p -->

<div class="alert alert-info collapse">
	<h4>権限項目の設定について</h4>
	<ul>
		<li>下記の一覧は、本システムのすべてのモジュールと、モジュールのグループ（[d]が付いています。ファイルシステムでのディレクトリに相当します）です。</li>
		<li>モジュールのグループはメニューの表示に使用されます。</li>
		<li>各モジュールに対して、名称（メニューの表示に使用されます）、アクセス制限の有無を設定できます。</li>
		<li>モジュールのグループに対しては名称のみの設定が可能です。アクセス制限の有無は設定しません。</li>
		<li>メニュー表示の際、モジュールのグループの中に、アクセス可能なモジュールがない場合、そのメニューは非表示となります。</li>
		<li>表示順が0以下のとき、メニューに表示しません。機能としては存在しても、メニューとして出すのではなく、特定の画面遷移によって利用できる機能があるためです。</li>
	</ul>
</div>

<form action="?" method="post" class=""
			onsubmit="return confirm('登録します。よろしいですか？');">
	<table class="table table-striped table-bordered">
		<thead>
			<tr>
				<th>権限項目コード</th>
				<th>&nbsp;</th>
				<th>メニュー名</th>
				<th>表示順</th>
				<th>アクセス<br>制限あり</th>
				<th>使用不可</th>
				<th>非表示</th>
				<th>管理者のみ<br>表示</th>
			</tr>
		</thead>
		<tbody>

<?php

	$i = 0;
	foreach ($this->vars["acos"] as $k => $v) {
		if ($v->m_authority_is_dir) {
			//モジュールのグループのとき（ディレクトリのとき）

?>
	
			<tr>
				<td><?php echo html::e($v->m_authority_id); ?><input type="hidden" name="m_authority_id[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_id); ?>"></td>
				<td>[d]</td>
				<td><input type="text" name="m_authority_name[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_name); ?>" class="form-control" tabindex="8"></td>
				<td><input type="text" name="m_authority_sort[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_sort); ?>" class="form-control num" style="ime-mode: disabled;"  tabindex="9"></td>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
			</tr>

<?php

		} else {
			//モジュールのとき（ファイルのとき）

?>

			<tr>
				<td><p class="left"><?php echo html::e($v->m_authority_id); ?><input type="hidden" name="m_authority_id[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_id); ?>"></p></td>
				<td></td>
				<td><input type="text" name="m_authority_name[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_name); ?>" class="form-control" tabindex="8"></td>
				<td><input type="text" name="m_authority_sort[<?php echo $i; ?>]" value="<?php echo html::e($v->m_authority_sort); ?>" class="form-control num" style="ime-mode: disabled;" tabindex="9"></td>
				<td><input type="checkbox" name="m_authority_access_flg[<?php echo $i; ?>]" value="1" <?php echo ($v->m_authority_access_flg ? ' checked="checked"' : ''); ?> tabindex="10"></td>
				<td><input type="checkbox" name="m_authority_is_status[<?php echo $i; ?>]" value="1" <?php echo ($v->m_authority_is_status ? ' checked="checked"' : ''); ?> tabindex="11"></td>
				<td><input type="checkbox" name="m_authority_hide_flg[<?php echo $i; ?>]" value="1" <?php echo ($v->m_authority_hide_flg ? ' checked="checked"' : ''); ?> tabindex="12"></td>
				<td><input type="checkbox" name="m_authority_admin_disp_flg[<?php echo $i; ?>]" value="1" <?php echo ($v->m_authority_admin_disp_flg ? ' checked="checked"' : ''); ?> tabindex="13"></td>
			</tr>

<?php

		}
		++$i;
	}

?>

		</tbody>
	</table>
	<div class="form-actions">
		<button type="submit" class="btn btn-primary"><span class="glyphicon glyphicon-pencil">　登　録　</button>
		<input type="hidden" name="a" value="register">
	</div>
</form>
