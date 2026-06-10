<ul class="nav nav-tabs">
	<li class="active"><a href="?"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
	<li><a href="?a=input"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
</ul>

<div class="panel-body">
	<form id="searchConditions" action="" method="get">
		<div class="panel panel-default">
			<div class="panel-body">
				<div class="row">
					<div class="col-sm-3">
						<label>ステータス</label>
						<select name="m_user_status" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options(constant::$statuses, $this->request["m_user_status"]); ?>
						</select>
					</div>
					<div class="col-sm-3">
						<label>ユーザーアカウント</label>
						<input type="text" name="m_user_account" value="<?php echo html::e($this->request["m_user_account"]) ?>" class="form-control" style="ime-mode: disabled;">
					</div>
					<div class="col-sm-3">
						<label>ユーザー名</label>
						<input type="text" name="m_user_name" value="<?php echo html::e($this->request["m_user_name"]); ?>" class="form-control" style="ime-mode: active;">
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-sm-6 form-inline">
						表示件数 <input type="text" name="limit" value="<?php echo html::e($this->request["limit"]); ?>" class="form-control num" style="width:5em; ime-mode: disabled;" maxlength="4">
					</div>
					<div class="col-sm-6 text-right">
						<button type="button" onclick="clearSearchForm();" class="btn btn-default">条件クリア</button>
						<button type="button" class="btn btn-primary fat-btn btn_click" a="search" data-loading-text="検　索　中..."><span class="glyphicon glyphicon-search"></span>　検　索　</button>
						<input type="hidden" name="a" value="">
						<input type="hidden" name="order" value="<?php echo html::e($this->request["order"]); ?>">
					</div>
				</div>
			</div>
		</div>
	</form>
</div>

<?php if (is_array($this->vars["list"]) && count($this->vars["list"])) { ?>

<div class="cResultList">

	<?php echo html::pageInfo($this->vars["m"]); ?>
	<?php echo html::pager($this->vars["m"], $this->request); ?>

	<table class="table table-striped table-bordered table-hover">
		<colgroup>
			<col style="width:  7%;" />
			<col style="width:  6%;" />
			<col style="width: 28%;" />
			<col style="width: 59%;" />
		</colgroup>
		<thead>
			<tr>
				<th>詳細</th>
				<th>ステータス</th>
				<th>ユーザー名</th>
				<th><a href="?<?php echo html::bq($this->request, array('a' => 'search', 'order' => 1, 'link' => 1, 'offset' => 0)); ?>">ユーザーアカウント</a></th>
			</tr>
		</thead>
		<tbody>

<?php

		foreach ($this->vars["list"] as $v) {

?>

		<tr>
			<td><a href="?a=input&m_user_id=<?php echo $v->m_user_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> 編集</a></td>
			<td><?php echo constant::$statuses[$v->m_user_status] ?></td>
			<td><?php echo html::e($v->m_user_name); ?></td>
			<td><?php echo html::e($v->m_user_account); ?></td>
		</tr>

<?php

		}

?>

		</tbody>
	</table>
</div>

<?php

	} else {
		echo "<p>対象はありません。</p>";
	}

?>
<script>
$(function(){
	$(document).on("click", ".btn_click", function() {
		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
//		$(".fat-btn").button("reset");
	});
});
</script>
