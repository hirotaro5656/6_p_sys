<?php

	//-----データの整形--------------------------------------------------------------------------------------------------------------------------------------------------------
	//振り分けデータを配列へ入れ込む
	//sakusei_su_機械区分_片段サイズ_積層数_日付["suryo"]
	//の配列へ入れる
	//念のためidも一緒に持たせる
	$sakusei_data = array();
	foreach ((array)$this->vars["sakusei_data"] as $k => $v) {
		$_nm = "sakusei_su_". $v->t_weekly_work_plan_d_machine_kbn. "_". $v->t_weekly_work_plan_d_katadan_size. "_". $v->t_weekly_work_plan_d_sekiso_su. "_". $v->t_weekly_work_plan_d_work_date;
		$sakusei_data[$_nm]["suryo"] = $v->t_weekly_work_plan_d_sakusei_su;
		$sakusei_data[$_nm]["id"] = $v->t_weekly_work_plan_d_id;
	}

	$week = array( "日", "月", "火", "水", "木", "金", "土" );

	$machine_data_list = array(
					1 => "list_katadan",
					2 => "list_sekiso",
					3 => "list_cut",
		);

?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<title>生産計画表</title>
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

/* 週間作業予定作成元データ関係 */
.box_list_sagyo {
	font-size: 22px;
}

.box_list_sagyo th {
	font-size: 18px;
}

/* 機械毎の作業データ */
.box_machine_data {
	font-size: 18px;
}

.box_machine_data th {
	font-size: 18px;
	height: 50px;
}

.box_machine_data td {
	font-size: 26px;
	height: 40px;
}

.box_machine_data_title {
	width: 100%;
	font-weight: bold;
	font-size: 28px;
	margin-top: 25px;
	text-align: center;
}

/* 休日マーク */
.holiday {
	background-image: url("data:image/png;base64,<?php echo($this->vars["holiday_img"]); ?>");
	background-position: center top;
	background-repeat: no-repeat;
	background-size: 60% auto;
}

</style>
</head>
<body>

<?php

	foreach ($machine_data_list as $k_1 => $v_1) {

?>

	<div class="page">
		<div class="box">
			<div style="text-align:right;"><?php echo strlen($this->vars["m"]->t_weekly_work_plan_h_id) ? "【". $this->vars["m"]->t_weekly_work_plan_h_id. "】" : ""; ?></div>
			<div class="box_title">
				生産計画表
			</div>

			<div class="box_list_sagyo">

<?php

		//週間作業予定作成元データ -->
		echo write_list_sagyo($this->vars["list_sagyo"]);

?>

			</div>
		</div>
	</div>

	<!-- 機械毎に改ページ -->
	<div class="page-break"></div>

	<div class="page">
		<div class="box">
			<div style="text-align:right;"><?php echo strlen($this->vars["m"]->t_weekly_work_plan_h_id) ? "【". $this->vars["m"]->t_weekly_work_plan_h_id. "】" : ""; ?></div>
			<div class="box_machine_data">
				<div class="box_machine_data_title"><?php echo constant::$machine_kbn[$k_1]; ?>生産数</div>
				<table>
					<colgroup>
						<col style="width: 10%">
						<col style="width:  8%">
						<col style="width: 12%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="">
					</colgroup>
					<thead>
						<tr>
							<th>サイズ</th>
							<th>積層</th>
							<th>合計数</th>

<?php

		//日曜日も含めた日付を処理する
		for ($i = 1; $i <= 7; $i++) {
			$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));
			$_wk = $week[date("w", strtotime($_dt))];

			//日曜日は設定の対象外とする
			if (!(date("w", strtotime($_dt)))) {
				continue;
			}

			//休日の場合は目印をつける
			$_holiday = "";
			if (in_array($_dt, $this->vars["holiday_data"])) {
				$_holiday = "holiday";
			}

?>

							<th class="<?php echo $_holiday; ?>"><?php echo html::dateFormat($_dt, "m月d日"); ?>（<?php echo $_wk; ?>）</th>

<?php

		}

?>

							<th>小計</th>
						</tr>
					</thead>
					<tbody>

<?php

		//縦軸集計用
		$tate_total = array();

		//$this->vars["list_katadan"]など機械毎の配列を順に回す
		foreach ($this->vars[$v_1] as $k_2 => $v_2) {
			//縦軸の合計数の合計
			$tate_total["goukei_su"] = $tate_total["goukei_su"] + $v_2;

			list($_k, $_s) = explode("_", $k_2);

?>

						<tr>
							<td><?php echo html::e($_k); ?></td>
							<td style="text-align:right;"><?php echo html::e($_s); ?></td>
							<td style="text-align:right;"><?php echo html::nf($v_2); ?></td>

<?php

			//横軸集計用
			$yoko_total = 0;

			$machine_kbn = $k_1;
			//日曜日も含めた日付を処理する
			for ($i = 1; $i <= 7; $i++) {
				$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));
				$_nm = "sakusei_su_". $machine_kbn. "_". $_k. "_". (int)$_s. "_". $_dt;

				//日曜日は設定の対象外とする
				if (!(date("w", strtotime($_dt)))) {
					continue;
				}

				//日ごとの色々な数量の設定
				$sakusei_suryo = $sakusei_data[$_nm]["suryo"];

				//横軸の合計(小計)
				$yoko_total = $yoko_total + $sakusei_suryo;

				//縦軸の合計
				//$tate_total["yyyy-mm-dd"]毎に持つ
				//合計数は、$tate_total["goukei_su"]
				//小計数は、$tate_total["shokei_su"]
				$tate_total[$_dt] = $tate_total[$_dt] + $sakusei_suryo;

				//縦軸用の小計に数量を足し込む
				$tate_total["shokei_su"] = $tate_total["shokei_su"] + $sakusei_suryo;

?>

							<td style="text-align:right;"><?php echo html::nf($sakusei_suryo); ?></td>

<?php

			}

?>

							<td style="text-align:right;"><?php echo html::nf($yoko_total); ?></td>
						</tr>

<?php

		}

?>

						<tr>
							<td style="text-align:center;" colspan="2">総合計</td>
							<td style="text-align:right;"><?php echo html::nf($tate_total["goukei_su"]); ?></td>

<?php

		//日曜日も含めた日付を処理する
		for ($i = 1; $i <= 7; $i++) {
			$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));

			//日曜日は設定の対象外とする
			if (!(date("w", strtotime($_dt)))) {
				continue;
			}

?>

							<td style="text-align:right;"><?php echo html::nf($tate_total[$_dt]); ?></td>

<?php

		}

?>

							<td style="text-align:right;"><?php echo html::nf($tate_total["shokei_su"]); ?></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>

	<!-- 機械毎に改ページ -->
	<div class="page-break"></div>

<?php

	}

?>

</body>
</html>

<?php

	//週間作業予定作成元データ
	function write_list_sagyo($list_sagyo)
	{
		$html_table = '
				<table>
					<colgroup>
						<col style="width: 32%">
						<col style="width:  9%">
						<col style="width:  9%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="width: 10%">
						<col style="">
					</colgroup>
					<thead>
						<tr>
							<th>商品名</th>
							<th>個数</th>
							<th>C/S</th>
							<th>片段サイズ</th>
							<th>積層数</th>
							<th>片段<br>生産枚数</th>
							<th>生産<br>ブロック数</th>
							<th>生産<br>コア数</th>
						</tr>
					</thead>
					<tbody>';

		//最初にテーブル枠をセット
		$html = $html_table;

		$katadan_su = array();
		$block_su = array();
		$core_su = array();

		$kikaku_nm = array();
		$_kikaku_cnt = 1;
		$_tmp = "";
		foreach ($list_sagyo as $v) {
			$_kikaku_sekiso = $v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su;

			if ($_tmp != $_kikaku_sekiso) {
				$_tmp = $_kikaku_sekiso;
				$_kikaku_cnt = 1;
			}
			//作業場所ごとの合算数を取得
			//$変数_su["A485_28"] = 合算数
			$katadan_su[$_kikaku_sekiso] = $katadan_su[$_kikaku_sekiso] + $v->t_period_plan_d_katadan_su;
			$block_su[$_kikaku_sekiso] = $block_su[$_kikaku_sekiso] + $v->t_period_plan_d_block_su;
			$core_su[$_kikaku_sekiso] = $core_su[$_kikaku_sekiso] + $v->t_period_plan_d_core_su;

			//規格ごとの数を取得
			//$kikaku_nm["規格"] = rowspan数
			$kikaku_nm[$_kikaku_sekiso] = $_kikaku_cnt;
			$_kikaku_cnt++;
		}

		//表示最大行数をセット
		$max_col_cnt = 20;

		//改ページ用変数
		$page_break_cnt = 0;

		$cnt = 0;
		foreach ($list_sagyo as $v) {
			$_kikaku_sekiso = $v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su;
			$cnt++;

			if ($cnt == 1) {
				//日付ごとの件数を足しこむ
				$page_break_cnt = $page_break_cnt + $kikaku_nm[$_kikaku_sekiso];

				//最大行数まで来たら表示しきれないので改ページする
				if ($max_col_cnt <= $page_break_cnt) {
					$page_break_cnt = 0;
					$html .= '
					</tbody>
				</table>
				<div class="page-break"></div>';

					//テーブル枠をセット
					$html .= $html_table;
				}
			}

			$html .= '
						<tr>
							<td>'. html::e($v->m_product_abbreviation). '</td>
							<td style="text-align:right;">'. html::nf($v->t_period_plan_d_ps). '</td>
							<td style="text-align:right;">'. html::nf($v->t_period_plan_d_cs). '</td>';

			if ($cnt == 1) {
				$html .= '
							<td rowspan="'. $kikaku_nm[$_kikaku_sekiso]. '" style="text-align:center;">'. html::e($v->t_period_plan_d_katadan_size). '</td>
							<td rowspan="'. $kikaku_nm[$_kikaku_sekiso]. '" style="text-align:right;">'. html::nf($v->m_product_standard_sekiso_su). '</td>
							<td rowspan="'. $kikaku_nm[$_kikaku_sekiso]. '" style="text-align:right;">'. html::nf($katadan_su[$_kikaku_sekiso]). '</td>
							<td rowspan="'. $kikaku_nm[$_kikaku_sekiso]. '" style="text-align:right;">'. html::nf($block_su[$_kikaku_sekiso]). '</td>
							<td rowspan="'. $kikaku_nm[$_kikaku_sekiso]. '" style="text-align:right;">'. html::nf($core_su[$_kikaku_sekiso]). '</td>';
			}

			$html .= '
						</tr>';

			//片段・積層が切り替わった場合初期化
			if ($cnt == $kikaku_nm[$_kikaku_sekiso]) {
				//片段・積層の最終データ時に初期化
				$cnt = 0;
			}
		}

		$html .= '
					</tbody>
				</table>';
		return $html;
	}
?>
