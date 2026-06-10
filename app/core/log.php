<?php
class log
{
	static function w($l, $f)
	{
		//保存フォルダの元がない場合は作成
		if (!file_exists(cns_log_path)) {
			common::create_exists_dir(cns_log_path);
		}

		//保存フォルダの作成
		$d_dir_path = common::create_d_dir(cns_log_path);
//		$ymd_dir_path = common::create_ymd_dir(cns_log_path);

		$path = $d_dir_path. "/". $f;
		file_put_contents($path, $l, FILE_APPEND);
		chmod($path, 0777);
	}

	//cronログ開始
	static function start_cron_log($t_cron_log_kbn)
	{
		$columns = array();
		$columns["t_cron_log_kbn"] = "'". addslashes($t_cron_log_kbn). "'";
		$columns["t_cron_log_start_datetime"] = "now()";
		$columns["t_cron_log_end_datetime"] = "now()";
		$columns["t_cron_log_rdate"] = "now()";
		$q = "
				insert into t_cron_log (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		app::$db->exec($q);

		return (int)app::$db->lastInsertId();
	}

	//cronログ終了(OK時)
	static function end_cron_log_ok($id, $t_cron_log_memo = "")
	{
		$_t_cron_log_kekka = array_flip(constant::$t_cron_log_kekka);

		$columns = array();
		$columns["t_cron_log_end_datetime"] = "now()";
		$columns["t_cron_log_memo"] = "'". addslashes($t_cron_log_memo). "'";
		$columns["t_cron_log_kekka"] = $_t_cron_log_kekka["成功"];

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}
		$q = "
				update t_cron_log set ". implode(", ", $sets). " where t_cron_log_id = ". (int)$id;
		app::$db->exec($q);
	}

	//cronログ終了(NG時)
	static function end_cron_log_ng($id, $t_cron_log_memo)
	{
		$columns = array();
		$columns["t_cron_log_end_datetime"] = "now()";
		$columns["t_cron_log_memo"] = "'". addslashes($t_cron_log_memo). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}
		$q = "
				update t_cron_log set ". implode(", ", $sets). " where t_cron_log_id = ". (int)$id;
		app::$db->exec($q);
	}
}
