<?php

	//-----データの整形--------------------------------------------------------------------------------------------------------------------------------------------------------
	//振り分けデータを配列へ入れ込む
	//sakusei_su_機械区分_片段サイズ_積層数_日付["suryo"]
	//の配列へ入れる
	//念のためidも一緒に持たせる
	$sakusei_data = array();
	foreach ((array)$this->vars["sakusei_data"] as $k => $v) {
		$_s_nm = "sakusei_su_". $v->t_weekly_work_plan_d_machine_kbn. "_". $v->t_weekly_work_plan_d_katadan_size. "_". $v->t_weekly_work_plan_d_sekiso_su. "_". $v->t_weekly_work_plan_d_work_date;
		$sakusei_data[$_s_nm]["suryo"] = $v->t_weekly_work_plan_d_sakusei_su;
		$sakusei_data[$_s_nm]["id"] = $v->t_weekly_work_plan_d_id;
	}

	//作業実績データも同様に処理する
	$jisseki_data = array();
	foreach ((array)$this->vars["jisseki_data"] as $k => $v) {
		$_j_nm = "jisseki_su_". $v->t_weekly_work_performance_machine_kbn. "_". $v->t_weekly_work_performance_katadan_size. "_". $v->t_weekly_work_performance_sekiso_su. "_". $v->t_weekly_work_performance_work_date;
		$jisseki_data[$_j_nm]["suryo"] = $v->t_weekly_work_performance_sakusei_su;
		$jisseki_data[$_j_nm]["id"] = $v->t_weekly_work_performance_id;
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
	top: 10;
	left: 0;
	padding: 0;
	margin-left: 50px;

	width: 1020px;
	height: 720px;
	border:solid 1px transparent;

	/* デバッグ用 */
//	border:solid 1px #000000;
}

.page-break {
	page-break-before: always;
	clear: both;
}

.box {
	/* height: 50%; */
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
	font-size: 28px;
	margin-top: 25px;
	text-align: center;
}

/* 機械毎の作業データ */
.box_machine_data {
	font-size: 18px;
}

.box_machine_data th {
	font-size: 16px;
	height: 50px;
}

.box_machine_data td {
	font-size: 20px;
	/* height: 40px; */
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
			<div class="box_title">
				<?php echo constant::$machine_kbn[$k_1]; ?> 生産実績
			</div>
			<div style="text-align:right;"><?php echo strlen($this->vars["m"]->t_weekly_work_plan_h_id) ? "【". $this->vars["m"]->t_weekly_work_plan_h_id. "】" : ""; ?></div>

			<div class="box_machine_data">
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
		$tate_sakusei_su_total = array();
		$tate_jisseki_su_total = array();

		$tate_sakusei_hebe_su_total = array();
		$tate_jisseki_hebe_su_total = array();


		//$this->vars["list_katadan"]など機械毎の配列を順に回す
		foreach ($this->vars[$v_1] as $k_2 => $v_2) {
			//縦軸の合計数の合計
			$tate_sakusei_su_total["goukei_su"] = $tate_sakusei_su_total["goukei_su"] + $v_2;

			list($_k, $_s) = explode("_", $k_2);

?>

						<tr>
							<td style="text-align:center;"><?php echo html::e($_k); ?></td>
							<td style="text-align:right;"><?php echo html::e($_s); ?></td>
							<td style="text-align:right;"><?php echo html::nf($v_2); ?></td>

<?php

			//横軸集計用
			$yoko_sakusei_su_total = 0;
			$yoko_jisseki_su_total = 0;

			$yoko_sakusei_hebe_su_total = 0;
			$yoko_jisseki_hebe_su_total = 0;

			$machine_kbn = $k_1;
			//日曜日も含めた日付を処理する
			for ($i = 1; $i <= 7; $i++) {
				$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));
				$_s_nm = "sakusei_su_". $machine_kbn. "_". $_k. "_". (int)$_s. "_". $_dt;
				$_j_nm = "jisseki_su_". $machine_kbn. "_". $_k. "_". (int)$_s. "_". $_dt;

				//日曜日は設定の対象外とする
				if (!(date("w", strtotime($_dt)))) {
					continue;
				}

				//日ごとの色々な数量の設定
				$sakusei_suryo = $sakusei_data[$_s_nm]["suryo"];
				$jisseki_suryo = $jisseki_data[$_j_nm]["suryo"];

				$sakusei_hebe = cp::hebe_calc($_k, $_s ,$sakusei_suryo);
				$jisseki_hebe = cp::hebe_calc($_k, $_s ,$jisseki_suryo);

				//横軸の合計(小計)
				$yoko_sakusei_su_total = $yoko_sakusei_su_total + $sakusei_suryo;
				$yoko_jisseki_su_total = $yoko_jisseki_su_total + $jisseki_suryo;

				//横軸へーベー数の合計(小計)
				$yoko_sakusei_hebe_su_total = $yoko_sakusei_hebe_su_total + $sakusei_hebe;
				$yoko_jisseki_hebe_su_total = $yoko_jisseki_hebe_su_total + $jisseki_hebe;

				//縦軸の合計
				//$tate_sakusei_su_total["yyyy-mm-dd"]毎に持つ
				//$tate_jisseki_su_total["yyyy-mm-dd"]毎に持つ
				//合計数は、$tate_sakusei_su_total["goukei_su"]、$tate_jisseki_su_total["goukei_su"]
				//小計数は、$tate_sakusei_su_total["shokei_su"]、$tate_jisseki_su_total["shokei_su"]
				$tate_sakusei_su_total[$_dt] = $tate_sakusei_su_total[$_dt] + $sakusei_suryo;
				$tate_jisseki_su_total[$_dt] = $tate_jisseki_su_total[$_dt] + $jisseki_suryo;

				//縦軸用の小計に数量を足し込む
				$tate_sakusei_su_total["shokei_su"] = $tate_sakusei_su_total["shokei_su"] + $sakusei_suryo;
				$tate_jisseki_su_total["shokei_su"] = $tate_jisseki_su_total["shokei_su"] + $jisseki_suryo;

				//縦軸のへーベー数の合計
				$tate_sakusei_hebe_su_total[$_dt] = $tate_sakusei_hebe_su_total[$_dt] + $sakusei_hebe;
				$tate_jisseki_hebe_su_total[$_dt] = $tate_jisseki_hebe_su_total[$_dt] + $jisseki_hebe;

				//縦軸用へーベー数の小計に数量を足し込む
				$tate_sakusei_hebe_su_total["shokei_su"] = $tate_sakusei_hebe_su_total["shokei_su"] + cp::hebe_calc($_k, $_s ,$sakusei_hebe);
				$tate_jisseki_hebe_su_total["shokei_su"] = $tate_jisseki_hebe_su_total["shokei_su"] + cp::hebe_calc($_k, $_s ,$jisseki_hebe);

				//作業実績の結果を計算
				$kekka_suryo = $jisseki_suryo - $sakusei_suryo;
				$yoko_kekka_su_total = $yoko_jisseki_su_total - $yoko_sakusei_su_total;
				$tate_kekka_su_total[$_dt] = $tate_jisseki_su_total[$_dt] - $tate_sakusei_su_total[$_dt];
				$tate_kekka_su_total["shokei_su"] = $tate_jisseki_su_total["shokei_su"] - $tate_sakusei_su_total["shokei_su"];

?>

							<td style="text-align:right;">
								<!-- 日ごとの実績数 -->
								<div><?php echo html::nf($jisseki_suryo, "　"); ?></div>
								<!-- 日ごとの結果数 -->
								<div style="font-size: 80%;"><?php echo html::tf($kekka_suryo == 0, "　", $kekka_suryo); ?></div>
							</td>

<?php

			}

?>

							<td style="text-align:right;">
								<!-- サイズ毎の小計 -->
								<div><?php echo html::nf($yoko_jisseki_su_total, "　"); ?></div>
								<!-- サイズ毎の小計の結果 -->
								<div style="font-size: 80%;"><?php echo html::tf($yoko_kekka_su_total == 0, "　", $yoko_kekka_su_total); ?></div>
							</td>
						</tr>

<?php

		}

?>

						<tr>
							<td style="text-align:center;" colspan="2">総合計</td>
							<td style="text-align:right;">
								<?php echo html::nf($tate_sakusei_su_total["goukei_su"]); ?>
								<?php echo html::nf($tate_jisseki_su_total["goukei_su"]); ?>
							</td>

<?php

		//日曜日も含めた日付を処理する
		for ($i = 1; $i <= 7; $i++) {
			$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));

			//日曜日は設定の対象外とする
			if (!(date("w", strtotime($_dt)))) {
				continue;
			}

?>

							<td style="text-align:right;">
								<!-- 日ごとの総合計 -->
								<div><?php echo html::nf($tate_jisseki_su_total[$_dt], "　"); ?></div>
								<!-- 日ごとの総合計の結果 -->
								<div style="font-size: 80%;"><?php echo html::tf($tate_kekka_su_total[$_dt] == 0 , "　", $tate_kekka_su_total[$_dt]); ?></div>
							</td>

<?php

		}

?>

							<td style="text-align:right;">
								<!-- 小計の総合計 -->
								<div><?php echo html::nf($tate_jisseki_su_total["shokei_su"]); ?></div>
								<!-- 小計の総合計の結果 -->
								<div style="font-size: 80%;"><?php echo html::tf($tate_kekka_su_total["shokei_su"] == 0, "　", $tate_kekka_su_total["shokei_su"]); ?></div>
							</td>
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
