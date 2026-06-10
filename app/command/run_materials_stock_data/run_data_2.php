<?php
//外箱の注文漏れ処理
class run_data_2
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
		$log_id = log::start_cron_log($_t_cron_log_kbn["外箱の注文漏れ処理"]);

		//外箱の注文漏れ取得
		$q = "
				select
					   t_material_leak_order_id
					  ,t_material_leak_order_order_d_id t_order_d_id
					  ,t_material_leak_order_product_id t_order_d_product_id
					  ,t_material_leak_order_ps t_order_d_ps
					  ,t_material_leak_order_cs t_order_d_cs
				  from t_material_leak_order
				 where t_material_leak_order_type = 3
				   and t_material_leak_order_process_flg = 0";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//外箱送信からは共通の処理とする
		require_once(__DIR__. "/common_sotobako.php");
		$m = new common_sotobako();

		//処理開始
		$start_day = date("Y-m-d");
		$end_day = date("Y-m-d");
		$lead_time = 5;
		$m->run_sotobako($rows, $start_day, $end_day, $lead_time, 2);

		foreach ($rows as $k => $v) {
			$q = "
					update t_material_leak_order
					   set t_material_leak_order_process_flg = '1'
					 where t_material_leak_order_id = ". $v->t_material_leak_order_id;
			$this->db->exec($q);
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
