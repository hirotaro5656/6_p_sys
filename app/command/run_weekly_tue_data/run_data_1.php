<?php
//googleから祝日カレンダー取込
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
		$log_id = log::start_cron_log($_t_cron_log_kbn["祝日カレンダー取込"]);

		//今年と2年後くらいまでを取ってくる
		$from_y = date("Y");
		$to_y = date("Y") + 2;

		//既存データを削除
		$_y = array();
		for ($i = $from_y; $i <= $to_y; $i++) {
			$_y[] = $i;
		}

		$q = "
				delete from m_holiday_calendar 
				 where m_holiday_calendar_kbn = 1
				   and m_holiday_calendar_y in (". implode(",", $_y). ")";
		$this->db->exec($q);

		//祝日データを取得
		$holidays = common::get_holidays($from_y, $to_y);

		$line_cnt = 0;
		foreach ($holidays as $k => $v) {
			list($y, $m, $d) = explode("-", $k);

			$columns = array();
			$columns["m_holiday_calendar_kbn"] = "1";										//カレンダー区分 googleは「1」固定
			$columns["m_holiday_calendar_y"] = "'". addslashes($y). "'";					//年
			$columns["m_holiday_calendar_date"] = "'". addslashes($k). "'";					//年月日
			$columns["m_holiday_calendar_title"] = "'". addslashes($v). "'";				//祝日タイトル

			$q = "
					insert into m_holiday_calendar (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);

			$line_cnt++;
			//エラー判定
			if ($this->db->errorCode() != "00000") {
				$_e = $this->db->errorInfo();
				$this->set_error("【". __LINE__. "行目:". $k. "】". $_e[2]);
			}
		}

		$this->ok_msg[] = "祝日カレンダー：". $line_cnt. "件";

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
