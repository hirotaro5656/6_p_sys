<?php
//外箱の発注処理
//在庫の考え方として注文が入った分の外箱を最小ロット数分入荷する。
//注文分の外箱は在庫として計上せず、最小ロット - 外箱数 を在庫とする。
//例）30(現在在庫)、100(最小ロット)、80(必要cs数)
//						↓
//100(最小ロット) - 80(必要cs数) + 30(現在在庫) = 50(最終在庫数)

class run_data_1
{
	var $ok_msg = array();
	var $err_msg = array();
	var $db;

	function __construct()
	{
		//DB接続
		$this->db = app::$db;
	}

	function run_data()
	{
		//cronログ開始
		$_t_cron_log_kbn = array_flip(constant::$t_cron_log_kbn);
		$log_id = log::start_cron_log($_t_cron_log_kbn["外箱の注文処理"]);

		//実行日を取得(データは数値型の為、先頭の0なしで取得)
		$_d = date("j");

		//実行日の月末を取得
		$t = date("t");

		if ($_d == $t) {
			//実行日が月末の場合
			$d = "31";
		} else {
			//実行日が月末ではない場合
			$d = $_d;
		}

		//外箱の発注処理の設定取得
		$q = "
				select *
				  from m_materials_process_plan
				 where m_materials_process_plan_kbn = 1
				   and m_materials_process_plan_exec_day = ". $d;
		$s = $this->db->query($q);
		$o = $s->fetch();

		//対象データが存在するときのみ実行
		if ($o) {
//			//対象年月を取得。1日に実行の場合、当月の21日～末までを対象とする為、当日より21日後とする
//			$ym = date("Y-m", strtotime(date("Y-m-d"). "+21 day"));

			//長期連休前用の特殊設定
			$_renkyu = array();
			$_renkyu["2022-08-09"] = "2022-09";
			$_renkyu["2023-08-08"] = "2023-09";

			if (array_key_exists(date("Y-m-d"), $_renkyu)) {
				$ym = $_renkyu[date("Y-m-d")];
			} else {
				//対象年月を取得。1日に実行の場合、当月の21日～末までを対象とする為、当日より21日後とする
				//基本的にはこちらの処理が走る
				$ym = date("Y-m", strtotime(date("Y-m-d"). "+21 day"));
			}

			$start_day = $ym. "-". sprintf("%02d", (int)$o->m_materials_process_plan_start_day);
			$end_day = $ym. "-". sprintf("%02d", (int)$o->m_materials_process_plan_end_day);

			//2021-02-31と、日付が妥当でない場合は大抵月末なので再設定
			list($y, $m, $d) = explode("-", $end_day);
 			if (!checkdate($m, $d, $y)) {
				$end_day = date("Y-m-t", strtotime($y. "-". $m. "-01"));
			}

			//PDF用にリードタイムを取得
			$lead_time = (int)$o->m_materials_process_plan_hope_lead_time;

			$q = "
					select
						   *
					  from t_order_h a
				inner join t_order_d b
						on a.t_order_h_id = b.t_order_d_h_id
					 where a.t_order_h_status = '1'
					   and b.t_order_d_sotobako_flg = '0'
					   and b.t_order_d_kibo_noki_date >= '". $start_day. "'
					   and b.t_order_d_kibo_noki_date <= '". $end_day. "'";
			$rows = array();
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}

			//外箱送信からは共通の処理とする
			require_once(__DIR__. "/common_sotobako.php");
			$m = new common_sotobako();

			//処理開始
			$m->run_sotobako($rows, $start_day, $end_day, $lead_time, 1);

			//メッセージを引き継ぐ
			$this->ok_msg = array_merge($this->ok_msg, $m->ok_msg);
			$this->err_msg = array_merge($this->err_msg, $m->err_msg);
		}

		//cronログ終了
		if (count($this->err_msg)) {
			log::end_cron_log_ng($log_id, implode(PHP_EOL, $this->err_msg));
		} else {
			log::end_cron_log_ok($log_id, implode(PHP_EOL, $this->ok_msg));
		}
	}

	//とりあえず当面は最初の1件だけ
	function set_error($s)
	{
		if (empty($this->err_msg)) {
			$this->err_msg[] = $s;
		}
	}
}
