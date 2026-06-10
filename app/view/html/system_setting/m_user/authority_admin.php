<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->m_user_id) { ?>
	<li><a href="?a=detail&m_user_id=<?php echo $this->vars["m"]->m_user_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-file"></span> 詳細</a></li>
	<li class="active"><a href="?a=authority&m_user_id=<?php echo $this->vars["m"]->m_user_m_user_id; ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-ok"></span> 権限設定</a></li>
<?php } ?>
</ul>

<div class="panel-body">
	<div class="alert alert-info">
		<p>管理者はすべての機能を使用できます。</p>
		<p>管理者の権限は設定できません。</p>
	</div>
</div>