<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>期間計画表</title>
<style type="text/css">
html,body {
	margin: 0;
	padding: 0;
	border-style:none;
	-webkit-box-sizing: border-box;
	-moz-box-sizing: border-box;
	-ms-box-sizing: border-box;
	box-sizing: border-box;
}

.page {
	top: 0;
	left: 0;
	padding: 0;
	margin-left: 30px;

	width: 1070px;
	/* height: 720px; */
	border:solid 1px transparent;

	/* デバッグ用 */
//	border:solid 1px #000000;
}

.page-break {
	page-break-before: always;
	clear: both;
}

.box {
	border:solid 1px transparent;

	/* デバッグ用 */
//	border:solid 1px #000000;
}

/* 基本テーブル */
table {
    border-collapse: collapse;
    width: 100%;
}

th {
    border: 1px solid black;
}

td {
    border: 1px solid black;
}

/* タイトル */
.box div.box_title {
	width: 100%;
	font-weight: bold;
	font-size: 20px;
	margin-top: 25px;
	text-align: center;
}

</style>
</head>
<body>
	<div class="page">
		<div class="box">
			<div class="box_data">

<?php

			//表示最大行数をセット
			$max_col_cnt = 60;

			echo write_table_layout();

?>

<?php

			$cnt = 0;

			//改ページ用変数
			$page_break_cnt = 0;

			foreach ($this->vars["list"] as $v) {
				$cnt++;

				//日付ごとの初回データは上部に線を引く
				if ($cnt == 1) {
					//日付ごとの件数を足しこむ
					$page_break_cnt = $page_break_cnt + $v->t_period_plan_h_d_cnt;

					//最大行数まで来たら表示しきれないので改ページする
					if ($max_col_cnt <= $page_break_cnt) {
						$page_break_cnt = 0;

?>
					</tbody>
				</table>
				<div class="page-break"></div>

<?php

						//改ページしたのでテーブルの外枠を出力
						echo write_table_layout();
					}

?>

					<tr style="border-top: solid 2px;">
						<td rowspan="<?php echo $v->t_period_plan_h_d_cnt; ?>" style="text-align: center;"><?php echo html::dateFormat($v->t_period_plan_h_seisan_shuryo_date, "Y年m月d日"); ?></td>

<?php

				} else {

?>

					<tr>

<?php

				}

?>

						<td style="border-right:solid 2px;"><?php echo html::e($v->m_product_abbreviation); ?></td>
						<td style="text-align: right;"><?php echo html::nf($v->t_period_plan_d_ps); ?></td>
						<td style="text-align: right;"><?php echo html::nf($v->t_period_plan_d_cs); ?></td>

<?php

				//注文が切り替わった場合か、片段サイズが変わった場合
				if (($cnt == 1) || ($_katadan_size != $v->t_period_plan_s_katadan_size)) {
					$_katadan_size = $v->t_period_plan_s_katadan_size;

?>

						<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" style="text-align: center;"><?php echo html::e($v->t_period_plan_s_katadan_size); ?></td>
						<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" style="text-align: right;"><?php echo html::nf($v->t_period_plan_s_katadan_su); ?></td>
						<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" style="text-align: right;"><?php echo html::nf($v->t_period_plan_s_block_su); ?></td>
						<td rowspan="<?php echo $v->t_period_plan_s_d_cnt; ?>" style="text-align: right;"><?php echo html::nf($v->t_period_plan_s_core_su); ?></td>

<?php

				}

?>

						</tr>

<?php

				//注文が切り替わった場合初期化
				if ($cnt == $v->t_period_plan_h_d_cnt) {
					//明細の最終データ時に初期化
					$cnt = 0;
				}
			}

?>

					</tbody>
				</table>
			</div>
		</div>
	</div>
</body>
</html>

<?php

	//テーブルレイアウトを作成
	function write_table_layout()
	{
		$html = '
				<table style="border:solid 2px;">
					<colgroup>
						<col style="width: 15%">
						<col style="width: 32%">
						<col style="width:  8%">
						<col style="width:  8%">
						<col style="width: 10%">
						<col style="width:  9%">
						<col style="width:  9%">
						<col style="width:  9%">
					</colgroup>
					<thead>
						<tr>
							<th colspan="2" style="border-right:solid 2px;">生産内容</th>
							<th colspan="6">生産数量</th>
						</tr>
						<tr style="border-bottom: solid 2px;">
							<th>予定日</th>
							<th style="border-right:solid 2px;">商品名</th>
							<th>個数</th>
							<th>C/S</th>
							<th>片段サイズ</th>
							<th>片段枚数</th>
							<th>ブロック数</th>
							<th>コア数</th>
						</tr>
					</thead>
					<tbody>';
		return $html;
	}
?>
