<?php 
class constant
{
	//クーロン関係
	static $t_cron_log_kekka = array(0 => "失敗", 1 => "成功");
	static $t_cron_log_kbn = array(
			  1 => "祝日カレンダー取込"
			, 2 => "外箱の注文処理"
			, 3 => "外箱の注文漏れ処理"
	);

	//ajax戻値
	static $ajax_result = array("OK" => "1", "NG" => "0");

	static $escape = array("limit", "offset", "order");
	static $statuses = array(1 => "有効", 0 => "無効");
	static $no_limit = 999999;

	//リンク文字列生成用
	static $link_type = array(
			 "to" => 0					//どっかの画面→検索画面
			,"from" => 1				//検索画面→どっかの画面
			,"etc" => 9					//検索画面以外
	);

	//機械区分
	static $machine_kbn = array(
			  1 => "片段"
			, 2 => "積層"
			, 3 => "カット"
	);

	//一覧で使用する背景色
	static $list_bg_color = array(
			 'style="background-color: #fffafa;"'
			,'style="background-color: #f8f8ff;"'
	);

	//入出荷区分
	static $stock_kbn = array("nyuka" => 1, "shuka" => 2);

	//名称マスタ
	static $m_names_kbn_s = array(
			 "yojo_7" => "ジューテック"
			,"nitori" => "ニトリ"
			,"yojo_7_send" => "ジューテック送り先"
	);

	//生産工場
	static $production_factory_kbn = array(
			 "1" => "大野工場"
			,"2" => "滋賀工場"
	);
}
