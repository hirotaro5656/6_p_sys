
<ul class="nav nav-tabs">
	<li><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<?php

	if (!$this->messages) {
		$this->messages = array("削除しました。");
	}

?>
