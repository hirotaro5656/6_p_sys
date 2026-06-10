<?php
class mapper_t_weekly_work_plan extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "t_weekly_work_plan_h";
		$this->tableKey = "t_weekly_work_plan_h_id";
		$this->order = array(
				 0 => "t_weekly_work_plan_h.t_weekly_work_plan_h_id desc"

				,1 => "t_weekly_work_plan_h.t_weekly_work_plan_h_id desc"

				,-1 => "t_weekly_work_plan_h.t_weekly_work_plan_h_id"
			);
	}

	function insert($o)
	{
		//まずはヘッダーを登録
		$columns = array();
		$columns = $this->h_set_columns($o);

		$columns["t_weekly_work_plan_h_ruser"] = "'". addslashes($o->t_weekly_work_plan_h_ruser). "'";
		$columns["t_weekly_work_plan_h_rdatetime"] = "now()";

		$q = "
				insert into t_weekly_work_plan_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		//ヘッダーidを取得
		$o->t_weekly_work_plan_h_id = $this->db->lastInsertId();

		//明細を登録
		foreach ($o as $k => $v) {
			//数量情報のみ登録
			if (substr($k, 0, 10) == "sakusei_su") {
				list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("sakusei_su_", "", $k));

				$columns = array();
				$columns = $this->d_set_columns($k, $v);

				$columns["t_weekly_work_plan_d_h_id"] = $o->t_weekly_work_plan_h_id;

				$q = "
						insert into t_weekly_work_plan_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);
			}
		}

		//作業実績を登録
		foreach ($o as $k => $v) {
			//数量情報のみ登録
			if (substr($k, 0, 10) == "jisseki_su") {
				list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("jisseki_su_", "", $k));

				$columns = array();
				$columns = $this->j_set_columns($k, $v);

				$columns["t_weekly_work_performance_plan_h_id"] = $o->t_weekly_work_plan_h_id;

				$q = "
						insert into t_weekly_work_performance (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);
			}
		}

		//週間作業予定作成元idを登録
		foreach ($o->t_period_plan_h_ids as $k => $v) {
			$columns = array();
			$columns["t_weekly_work_plan_o_h_id"] = $o->t_weekly_work_plan_h_id;
			$columns["t_weekly_work_plan_o_period_plan_h_id"] = "'". addslashes($v). "'";

			$q = "
					insert into t_weekly_work_plan_o (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);
		}

		return true;
	}

	function update($o)
	{
		//まずはヘッダーを登録
		$columns = array();
		$columns = $this->h_set_columns($o);

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		//排他チェック
		$haita_kekka = $this->haita_check($o->{$this->tableKey}, $this->db);
		if ($haita_kekka["errno"] != "") {
			$this->errors[] = "【". $haita_kekka["errno"]. "】". $haita_kekka["error"];
			$this->errors[] = "しばらくたってから再度作業を行ってください。";
			return false;
		}
		if (!($haita_kekka["t_weekly_work_plan_h_udatetime"] == $o->t_weekly_work_plan_h_udatetime)){
			$this->errors[] = "他で情報が変更されています";
			$this->errors[] = "読込直し再度作業を行ってください。";
			return false;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->{$this->tableKey};
		$this->db->exec($q);

		//ヘッダーidを取得
		$o->t_weekly_work_plan_h_id = $o->{$this->tableKey};

		//明細を更新
		foreach ($o as $k => $v) {
			//数量情報のみ更新
			if (substr($k, 0, 10) == "sakusei_su") {
				list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("sakusei_su_", "", $k));

				$columns = array();
				$columns["t_weekly_work_plan_d_sakusei_su"] = (int)$v;

				$sets = array();
				foreach ($columns as $k => $v) {
					$sets[] = $k. " = ". $v;
				}

				$q = "
						update t_weekly_work_plan_d set ". implode(", ", $sets). " where t_weekly_work_plan_d_id = ". (int)$_id;
				$this->db->exec($q);
			}
		}

		//作業実績を更新
		foreach ($o as $k => $v) {
			//数量情報のみ更新
			if (substr($k, 0, 10) == "jisseki_su") {
				list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("jisseki_su_", "", $k));

				$columns = array();
				$columns["t_weekly_work_performance_sakusei_su"] = (int)$v;

				$sets = array();
				foreach ($columns as $k => $v) {
					$sets[] = $k. " = ". $v;
				}

				$q = "
						update t_weekly_work_performance set ". implode(", ", $sets). " where t_weekly_work_performance_id = ". (int)$_id;
				$this->db->exec($q);
			}
		}

		return true;
	}

	//排他チェック トランザクションの関係もあるからDBの接続も引数にいる。
	//トランザクションは呼び出す前にスタートさせておく。
	function haita_check($id, $db)
	{
		$q = "
			   select t_weekly_work_plan_h_udatetime
				 from ". $this->tableName. "
				where ". $this->tableKey. " = ". $id. "
				  for update";

		if ($r = $db->query($q)) {
			if ($o = $r->fetch()) {
				$haita["t_weekly_work_plan_h_udatetime"] = $o->t_weekly_work_plan_h_udatetime;
			}
		} else {
			$e = $db->errorInfo();
			$haita["errno"] = $e[1];
			$haita["error"] = $e[2];
		}
		return $haita;
	}

	function h_set_columns($o)
	{
		$columns = array();
		$columns["t_weekly_work_plan_h_status"] = $o->t_weekly_work_plan_h_status;
		$columns["t_weekly_work_plan_h_start_date"] = "'". addslashes($o->t_weekly_work_plan_h_start_date). "'";
		$columns["t_weekly_work_plan_h_end_date"] = "'". addslashes($o->t_weekly_work_plan_h_end_date). "'";
		$columns["t_weekly_work_plan_h_note"] = "'". addslashes($o->t_weekly_work_plan_h_note). "'";
		$columns["t_weekly_work_plan_h_uuser"] = "'". addslashes($o->t_weekly_work_plan_h_uuser). "'";
		$columns["t_weekly_work_plan_h_udatetime"] = "now()";

		return $columns;
	}

	function d_set_columns($k, $v)
	{
		list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("sakusei_su_", "", $k));

		$columns = array();
		$columns["t_weekly_work_plan_d_machine_kbn"] = "'". addslashes($_m). "'";
		$columns["t_weekly_work_plan_d_katadan_size"] = "'". addslashes($_k). "'";
		$columns["t_weekly_work_plan_d_sekiso_su"] = "'". addslashes($_s). "'";
		$columns["t_weekly_work_plan_d_work_date"] = "'". addslashes($_d). "'";
		$columns["t_weekly_work_plan_d_sakusei_su"] = "'". addslashes($v). "'";

		return $columns;
	}

	function j_set_columns($k, $v)
	{
		list($_m, $_k, $_s, $_d, $_id) = explode("_", str_replace("jisseki_su_", "", $k));

		$columns = array();
		$columns["t_weekly_work_performance_machine_kbn"] = "'". addslashes($_m). "'";
		$columns["t_weekly_work_performance_katadan_size"] = "'". addslashes($_k). "'";
		$columns["t_weekly_work_performance_sekiso_su"] = "'". addslashes($_s). "'";
		$columns["t_weekly_work_performance_work_date"] = "'". addslashes($_d). "'";
		$columns["t_weekly_work_performance_sakusei_su"] = "'". addslashes($v). "'";

		return $columns;
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		//検索条件をセット
		$where = array();
		$where = common::set_where($c);
		if ($where) {
			$where_str = "where ". implode(" and ", $where);
		}

		//検索
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from	". $this->tableName. "
						". $where_str. "
				 order by
						". $c["order"]. "
				 limit
						". $c["limit"]. "
				 offset
						". $c["offset"];

		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//総件数
		if ($r = $this->db->no_log_query("select found_rows()")) {
			$this->search_count = $r->fetchColumn(0);
		}

		return $rows;
	}

	function find_list($id)
	{
		$q = "
				select
						*
				  from t_weekly_work_plan_h a
			inner join t_weekly_work_plan_d b
					on a.t_weekly_work_plan_h_id = b.t_weekly_work_plan_d_h_id

				 where a.t_weekly_work_plan_h_id = ". $id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}

	function t_weekly_work_plan_o_info($h_id)
	{
		//検索
		$q = "
				select
					   t_weekly_work_plan_o_period_plan_h_id
				  from t_weekly_work_plan_o
				 where t_weekly_work_plan_o_h_id = ". $h_id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			//ここだけ特別でidを配列でもらう
			$rows = $r->fetchAll(PDO::FETCH_COLUMN);
		}
		return $rows;
	}

	function change_status($o)
	{
		$columns = array();
		$columns["t_weekly_work_plan_h_status"] = "'". addslashes($o->t_weekly_work_plan_h_status). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->t_weekly_work_plan_h_id;
		$this->db->exec($q);
	}

	function verify($o)
	{
		//特にチェックなし
		return !$this->errors;
	}
}
