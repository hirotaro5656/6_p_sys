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
						<label>区分</label>
						<select name="m_names_kbn" class="form-control">
							<option value=""> - - - </option>
							<?php echo html::options($this->vars["m_names_kbns_pulldown"], $this->request["m_names_kbn"]); ?>
						</select>
					</div>
					<div class="col-sm-3">
						<label>名称</label>
						<input type="text" name="m_names_nm" value="<?php echo html::e($this->request["m_names_nm"]); ?>" class="form-control" style="ime-mode: active;">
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
			<col style="width: 10%;" />
			<col style="width: 10%;" />
			<col style="width: 23%;" />
			<col style="width: 40%;" />
			<col style="width: 10%;" />
		</colgroup>
		<thead>
			<tr>
				<th>詳細</th>
				<th>有効・無効</th>
				<th>区分</th>
				<th><a href="?<?php echo html::bq($this->request, array('a' => 'search', 'order' => 2, 'link' => 1)); ?>">名称</a></th>
				<th>フリーエリア</th>
				<th>表示順</th>
			</tr>
		</thead>
		<tbody>

<?php

		foreach ($this->vars["list"] as $v) {
			//フリーエリアの情報表示
			$free_area = array();
			for ($i = 1; $i <= 10; $i++) {
				$_m_names_free_area_nm = "m_names_free_area_". $i;
				if (strlen($v->$_m_names_free_area_nm)) {
					$free_area[] = "・". $v->$_m_names_free_area_nm;
				}
			}

?>

		<tr>
			<td><a href="?a=input&m_names_id=<?php echo $v->m_names_id ?><?php echo html::e($this->vars["map"]["from"]); ?>"><span class="glyphicon glyphicon-file"></span> 編集</a></td>
			<td><?php echo constant::$statuses[$v->m_names_status] ?></td>
			<td><?php echo html::e($this->vars["m_names_kbns_pulldown"][$v->m_names_kbn]); ?></td>
			<td><?php echo html::e($v->m_names_nm); ?></td>
			<td><?php echo implode("<br>", $free_area); ?></td>
			<td><?php echo html::e($v->m_names_disp_sort); ?></td>
		</tr>

<?php

		}

?>

		</tbody>
	</table>
</div>

<?php

	} else {
		echo "<p>該当ありませんでした。</p>";
	}

?>
<script>
$(function(){
	$(document).on("click", ".btn_click", function() {
		$("input[name=a]").val($(this).attr("a"));
		$("#searchConditions").submit();
	});
});
</script>
