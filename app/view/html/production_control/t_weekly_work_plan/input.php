<style type="text/css">
.total {
	font-size: 150%;
}
</style>

<ul class="nav nav-tabs">
	<li><a href="?a=search<?php echo html::e($this->vars["map"]["to"]); ?>&t_weekly_work_plan_h_status=1"><span class="glyphicon glyphicon-search"></span> 検索</a></li>
<?php if ($this->vars["m"]->t_weekly_work_plan_h_id) { ?>
	<li class="active"><a href="?a=input&t_weekly_work_plan_h_id=<?php echo $this->vars["m"]->t_weekly_work_plan_h_id ?><?php echo html::e($this->vars["map"]["etc"]); ?>"><span class="glyphicon glyphicon-edit"></span> 編集</a></li>
<?php } else { ?>
	<li class="active"><a href="#"><span class="glyphicon glyphicon-plus"></span> 新規登録</a></li>
<?php } ?>
</ul>
<form action="" method="post" class="" id="form1"
			onsubmit="return confirm('登録します。よろしいですか？');">
	<div class="col-sm-12 form-inline">
		<div class="col-sm-7 right">
			<h3>各作業ごとの数量 <?php echo strlen($this->vars["m"]->t_weekly_work_plan_h_id) ? "【". $this->vars["m"]->t_weekly_work_plan_h_id. "】" : ""; ?></h3>
		</div>

		<div class="col-sm-5 right">
			<select name="t_weekly_work_plan_h_status" class="form-control" style="margin-top: 15px;">
				<?php echo html::options(constant::$statuses, $this->vars["m"]->t_weekly_work_plan_h_status); ?>
			</select>
		</div>
	</div>

	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width: 20%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="width:  5%">
		<col style="width: 10%">
		<col style="width: 10%">
		<col style="">
	</colgroup>
	<thead>
		<tr>
			<th class="center" colspan="2">商品名</th>
			<th class="center">個数</th>
			<th class="center">C/S</th>
			<th class="center">サイズ</th>
			<th class="center">積層数</th>
			<th class="center">片段生産枚数</th>
			<th class="center">生産ブロック数</th>
			<th class="center">生産コア数</th>
		</tr>
	</thead>
		<tbody>

<?php

	$katadan_su = array();
	$block_su = array();
	$core_su = array();

	$kikaku_nm = array();
	$_kikaku_cnt = 1;
	$_tmp = "";
	foreach ($this->vars["list_sagyo"] as $v) {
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

	$cnt = 0;
	$cn = 0;
	foreach ($this->vars["list_sagyo"] as $v) {
		$_kikaku_sekiso = $v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su;
		$cnt++;

?>
		<tr <?php echo constant::$list_bg_color[$cn]; ?>>

			<td><?php echo html::e($v->m_product_nm); ?></td>
			<td><?php echo html::e($v->m_product_abbreviation); ?></td>
			<td class="right"><?php echo html::nf($v->t_period_plan_d_ps); ?></td>
			<td class="right"><?php echo html::nf($v->t_period_plan_d_cs); ?></td>

<?php

			if ($cnt == 1) {

?>

			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>" class="center"><?php echo html::e($v->t_period_plan_d_katadan_size); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>" class="right"><?php echo html::nf($v->m_product_standard_sekiso_su); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>" class="right"><?php echo html::nf($katadan_su[$_kikaku_sekiso]); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>" class="right"><?php echo html::nf($block_su[$_kikaku_sekiso]); ?></td>
			<td rowspan="<?php echo $kikaku_nm[$_kikaku_sekiso]; ?>" class="right"><?php echo html::nf($core_su[$_kikaku_sekiso]); ?></td>

<?php

		}

?>

		</tr>

<?php

		//片段・積層が切り替わった場合初期化
		if ($cnt == $kikaku_nm[$_kikaku_sekiso]) {
			//片段・積層の最終データ時に初期化
			$cnt = 0;

			//注文ごとのtrの色も変える
			if ($cn) {
				$cn = 0;
			} else {
				$cn = 1;
			}
		}
	}

?>

		</tbody>
	</table>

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

	$td_color = 'bgcolor="#ffeaf4"';

	foreach ($machine_data_list as $k_1 => $v_1) {

?>

	<h3 class="center"><?php echo constant::$machine_kbn[$k_1]; ?></h3>
	<table class="table table-striped table-bordered table-hover">
		<colgroup>
			<col style="width: 15%">
			<col style="width:  3%">
			<col style="width:  6%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  5%">
			<col style="width:  6%">
			<col style="width: 10%">
		</colgroup>
		<thead>
			<tr>
				<th rowspan="2" class="center">サイズ</th>
				<th rowspan="2" class="center">積層</th>
				<th rowspan="2" class="center">合計数</th>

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
			if (in_array($_dt, $this->vars["holiday"])) {
				$_holiday = "holiday";
			}

?>

				<th colspan="2" class="center <?php echo $_holiday; ?>"><?php echo html::dateFormat($_dt, "m月d日"); ?>（<?php echo $_wk; ?>）</th>

<?php

		}

?>

				<th colspan="2" class="center">小計</th>
			</tr>

			<tr>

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
			if (in_array($_dt, $this->vars["holiday"])) {
				$_holiday = "holiday";
			}

?>

				<th class="center <?php echo $_holiday; ?>">予定</th>
				<th class="center <?php echo $_holiday; ?>">実績</th>

<?php

		}

?>

				<th class="center">予定</th>
				<th class="center">実績</th>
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
			$tate_jisseki_su_total["goukei_su"] = $tate_jisseki_su_total["goukei_su"] + $v_2;

			list($_k, $_s) = explode("_", $k_2);

?>

		<tr>
			<td><?php echo html::e($_k); ?></td>
			<td><?php echo html::e($_s); ?></td>
			<td class="right"><?php echo html::nf($v_2); ?></td>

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

				//-------------------------------------------------------------------------------------------
				//カットの場合はへーベー数ではないっぽいからすべてクリアして表示しない。
				if ($k_1 == 3) {
					$sakusei_hebe = 0;
					$jisseki_hebe = 0;
					$yoko_sakusei_hebe_su_total = 0;
					$yoko_jisseki_hebe_su_total = 0;
					$tate_sakusei_hebe_su_total = array();
					$tate_jisseki_hebe_su_total = array();
				}
				//-------------------------------------------------------------------------------------------

?>

			<td <?php echo $td_color; ?>>
				<!-- 日ごとの作成数 -->
				<div><input type="number" name="<?php echo $_s_nm. "_". (int)$sakusei_data[$_s_nm]["id"]; ?>" value="<?php echo html::tf($sakusei_suryo == 0, "", $sakusei_suryo); ?>" id="<?php echo html::e($sakusei_data[$_s_nm]["id"]); ?>" class="form-control" style="width:5em; font-size: 125%; text-align: right;"></div>
				<!-- 日ごとの作成へーベー数 -->
				<div class="right col-sm-10"><?php echo html::nf($sakusei_hebe); ?></div>
			</td>
			<td>
				<!-- 日ごとの実績数 -->
				<div><input type="number" name="<?php echo $_j_nm. "_". (int)$jisseki_data[$_j_nm]["id"]; ?>" value="<?php echo html::tf($jisseki_suryo == 0, "", $jisseki_suryo); ?>" id="<?php echo html::e($jisseki_data[$_j_nm]["id"]); ?>" class="form-control" style="width:5em; font-size: 125%; text-align: right;"></div>
				<!-- 日ごとの実績へーベー数 -->
				<div class="right col-sm-10"><?php echo html::nf($jisseki_hebe); ?></div>
			</td>

<?php

			}

			//差分を出す
			$_sa = (int)$yoko_jisseki_su_total - (int)$yoko_sakusei_su_total;

			$sabun = "";
			if ($_sa == 0) {
				$sabun = '&nbsp;&nbsp;';
			} elseif ($_sa < 0) {
				//マイナスの場合
				$sabun = '<font color="ff0000">（-'. html::nf(($_sa * -1)). '）</font>';
			} else {
				//プラスの場合
				$sabun = '<font color="0000ff">（+'. html::nf($_sa). '）</font>';
			}

?>

			<td <?php echo $td_color; ?>>
				<!-- サイズ毎の作成数の小計 -->
				<div class="right total"><?php echo html::nf($yoko_sakusei_su_total, "　"); ?></div>
				<!--<div class="right"><?php echo html::nf($yoko_sakusei_hebe_su_total); ?></div>-->
			</td>
			<td>
				<!-- サイズ毎の実績数の小計 -->
				<div class="right total"><?php echo html::nf($yoko_jisseki_su_total, "　"); ?></div>
				<div class="right"><?php echo $sabun; ?></div>
				<!--<div class="right"><?php echo html::nf($yoko_jisseki_hebe_su_total); ?></div>-->
			</td>
		</tr>

<?php

		}

?>

		<tr>
			<td colspan="3">総合計</td>

<?php

		//日曜日も含めた日付を処理する
		for ($i = 1; $i <= 7; $i++) {
			$_dt = date("Y-m-d", strtotime($this->vars["start_date"]. " ". ($i + ($k_1 - 1)). " day"));

			//日曜日は設定の対象外とする
			if (!(date("w", strtotime($_dt)))) {
				continue;
			}

?>

			<td <?php echo $td_color; ?>>
				<!-- 日ごとの作成数の総合計 -->
				<div class="right total"><?php echo html::nf($tate_sakusei_su_total[$_dt], "　"); ?></div>
				<div class="right"><?php echo html::nf($tate_sakusei_hebe_su_total[$_dt], "　"); ?></div>
			</td>
			<td>
				<!-- 日ごとの実績数の総合計 -->
				<div class="right total"><?php echo html::nf($tate_jisseki_su_total[$_dt], "　"); ?></div>
				<div class="right"><?php echo html::nf($tate_jisseki_hebe_su_total[$_dt], "　"); ?></div>
			</td>

<?php

		}

		//差分を出す
		$_sa = (int)$tate_jisseki_su_total["shokei_su"] - (int)$tate_sakusei_su_total["shokei_su"];

		$sabun = "";
		if ($_sa == 0) {
			$sabun = '&nbsp;&nbsp;';
		} elseif ($_sa < 0) {
			//マイナスの場合
			$sabun = '<font color="ff0000">（-'. html::nf(($_sa * -1)). '）</font>';
		} else {
			//プラスの場合
			$sabun = '<font color="0000ff">（+'. html::nf($_sa). '）</font>';
		}

?>

			<td <?php echo $td_color; ?>>
				<!-- 作成数の小計の総合計 -->
				<div class="right total"><?php echo html::nf($tate_sakusei_su_total["shokei_su"]); ?></div>
				<!--<div class="right"><?php echo html::nf($tate_sakusei_hebe_su_total["shokei_su"], 0); ?></div>-->
			</td>
			<td>
				<!-- 実績数の小計の総合計 -->
				<div class="right total"><?php echo html::nf($tate_jisseki_su_total["shokei_su"]); ?></div>
				<div class="right"><?php echo $sabun; ?></div>
				<!--<div class="right"><?php echo html::nf($tate_jisseki_hebe_su_total["shokei_su"], 0); ?></div>-->
			</td>
		</tr>
		</tbody>
	</table>

<?php

	}

?>

	<table class="table table-bordered table-striped">
	<colgroup>
		<col style="width:10%">
		<col style="">
	</colgroup>
		<tr>
			<th>メモ</th>
			<td><textarea name="t_weekly_work_plan_h_note" rows="5" cols="80" class="form-control order_h_input" style="ime-mode: active;"><?php echo html::e($this->vars["m"]->t_weekly_work_plan_h_note); ?></textarea></td>
		</tr>
	</table>

	<div class="form-actions col-sm-8 form-inline">
		<button type="button" class="btn btn-primary exec" exec="register"><span class="glyphicon glyphicon-pencil"></span>　登　録　</button>
		<button type="button" class="btn btn-warning pdf_output" exec="1"><span class="glyphicon glyphicon-print"></span>　生 産 計 画 表 出 力　</button>
		<button type="button" class="btn btn-warning pdf_output" exec="2"><span class="glyphicon glyphicon-print"></span>　作 業 実 績 出 力　</button>
		<input type="hidden" name="t_weekly_work_plan_h_id" value="<?php echo html::e($this->vars["m"]->t_weekly_work_plan_h_id); ?>">
		<input type="hidden" name="a" value="">
		<input type="hidden" name="t_weekly_work_plan_h_udatetime" value="<?php echo html::e($this->vars["m"]->t_weekly_work_plan_h_udatetime); ?>">

		<input type="hidden" name="t_weekly_work_plan_h_start_date" value="<?php echo html::e(date('Y-m-d', strtotime($this->vars['start_date']. ' +1 day'))); ?>">
		<input type="hidden" name="t_weekly_work_plan_h_end_date" value="<?php echo html::e($this->vars["end_date"]); ?>">

<?php

	foreach ($this->vars["t_period_plan_h_ids"] as $k => $v) {

?>

		<input type="hidden" name="t_period_plan_h_ids[]" value="<?php echo html::e($v); ?>">

<?php

	}

?>

	</div>

<style type="text/css">
.modal-dialog {
	width: 50%;
}

.modal-ul {
	font-size: 1.2em;
}

.modal-ul > li {
    margin-top: 10px;
}

.hosoku-ul > li {
    margin-top:8px;
}


.hosoku-li {
	font-size: 0.8em;
}

</style>

	<div class="col-sm-4 text-right">
		<button type="button" class="btn btn-info" data-toggle="modal" data-target="#oboegaki">
			？
		</button>
	</div>

	<!-- モーダル・ダイアログ -->
	<div class="modal fade" id="oboegaki" tabindex="-1">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal"><span>×</span></button>
					<h4 class="modal-title center">覚書：2021-06現在</h4>
				</div>
				<div class="modal-body">

					<ul class="modal-ul">
						<li>生産数目標値<font color="#ff69b4">　※２０２１年３月の１５％増</font>
							<ul class="hosoku-ul">
								<li>
									<font size="5.2em;" style="font-weight: 600;">片段：約３０,０００枚</font>（１６,０００へーベー）
									<div class="hosoku-li">２０２１年３月：約２３,０００枚</div>
								</li>
								<li>
									<font size="5.2em;" style="font-weight: 600;">積層：約７３０ブロック</font>（１１,０００へーベー）
									<div class="hosoku-li">２０２１年３月：約６４０ブロック</div>
									<div class="hosoku-li">時間あたり平均：Ａ４８５×２８枚＠４０個</div>
								</li>
							</ul>
						</li>
						<li>コスト目標値（へーベーにて計算）</font>
							<ul class="hosoku-ul">
								<li>
									片段：２０,０００円 ÷ 【１６,０００へーベー】 ＝ １．２５円<br>
									<div class="hosoku-li">２０２１年３月：２０,０００円 ÷ 【１２,０００へーベー】 ＝ １．６７円</div>
								</li>
								<li>
									積層：４０,０００円（＠２人） ÷ 【１１,０００へーベー】 ＝ ３．６４円
									<div class="hosoku-li">２０２１年３月：４０,０００円 ÷ 【９,５００へーベー】 ＝ ４．２１円</div>
								</li>
							</ul>
						</li>
						<li>
							算出のベースは、人件費：＠２万、電気代６０万、月の重油代：１３万
							<div class="hosoku-li">片段が１６日稼働になると、電気代約１０万、重油２０％ＯＦＦになる予定</div>
						</li>
						<li>片段、積層に関しての作業ボリュームに関してはへーベー数で算出。</li>
						<li>
							へーベー数参考値<br>
							<div class="hosoku-li">片段：２枚で約１へーベー</div>
							<div class="hosoku-li">積層：１ブロックで約１５へーベー（５４．６円）</div>
						</li>
					</ul>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">閉じる</button>
				</div>
			</div>
		</div>
	</div>
</form>

<form action="" method="post" class="" id="form2">
	<input type="hidden" name="a" value="">
	<input type="hidden" name="pdf_kbn" value="">
	<input type="hidden" name="t_weekly_work_plan_h_id" value="<?php echo html::e($this->vars["m"]->t_weekly_work_plan_h_id); ?>">
</form>
<script>
$(function(){
	//実行ボタン
	$(document).on("click", ".exec", function() {
		$("input[name=a]").val($(this).attr("exec"));
		$("#form1").submit();
	});

	//PDF出力ボタン
	$(document).on("click", ".pdf_output", function() {
		$("input[name=a]").val("pdf_output");
		$("input[name=pdf_kbn]").val($(this).attr("exec"));
		$("#form2").submit();
	});
});
</script>
