<?php
/**
 * タイマー処理
 * 
 * 10 * * * * php schedule.php
 * 必要なら1分にするけど、今は10分で十分
 */
date_default_timezone_set("Asia/Tokyo");

$r = null;
$e = null;
$Hi = date("H:i");
$H = date("H");
$i = date("i");
$d = date("d");
$w = date("w");
$php = "/usr/bin/php74";
$pwd = __DIR__;

//------------------------------------------------------------------------------
//毎日 1時
if ($Hi == "01:00") {
	//火曜日
	if ($w == "2") {
		//週次データ取込を行う
		exec($php. " ". $pwd. "/command/run_weekly_tue_data.php", $r, $e);
	}
}

//------------------------------------------------------------------------------
//毎日 6時
if ($Hi == "06:00") {
	//色々日時で処理を行う
	exec($php. " ". $pwd. "/command/run_daily_data.php", $r, $e);
}

//------------------------------------------------------------------------------
//毎日 7時
if ($Hi == "07:00") {
	//資材在庫の処理を行う
	exec($php. " ". $pwd. "/command/run_materials_stock_data.php", $r, $e);
}