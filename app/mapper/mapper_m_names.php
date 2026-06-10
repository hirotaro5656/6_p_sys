<?php
class mapper_m_names extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_names";
		$this->tableKey = "m_names_id";
		$this->order = array(
				 0 => "m_names.m_names_disp_sort, m_names_id desc"

				,1 => "m_names.m_names_id"
				,2 => "m_names.m_names_nm"

				,-1 => "m_names.m_names_id desc"
				,-2 => "m_names.m_names_nm desc"

				,99999 => "m_names.m_names_kbn, m_names.m_names_disp_sort"
			);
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

	function find($m_names_id)
	{
		//main
		$q = "
				select
						*
				  from
						". $this->tableName. "
				 where
						". $this->tableKey. " = ". (int)$m_names_id;

		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		return $o;
	}

	function names_list($m_names_kbn, $status = "1")
	{
		//検索
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from	". $this->tableName. "
				 where m_names_kbn = '". $m_names_kbn. "'";
		if ($status != "all") {
			$q .= "
					   and m_names_status = '". $status. "'";
		}
		$q .= "
				 order by
					   m_names_disp_sort";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		return $rows;
	}

	function insert($o)
	{
		$columns = array();
		$columns = $this->set_columns($o);

		$columns["m_names_ruser"] = "'". addslashes($o->m_names_ruser). "'";
		$columns["m_names_rdatetime"] = "now()";

		$q = "
				insert into ". $this->tableName. " (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
			$o->m_names_id = $this->db->lastInsertId();
		} elseif ($this->db->errorCode() == "23000") {
			$this->errors[] = "キーが重複しています。";
		} else {
			$this->errors[] = "登録できませんでした。";
		}
		return ($this->db->errorCode() == "00000");
	}

	function update($o)
	{
		$columns = array();
		$columns = $this->set_columns($o);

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
		if (!($haita_kekka["m_names_udatetime"] == $o->m_names_udatetime)){
			$this->errors[] = "他で情報が変更されています";
			$this->errors[] = "読込直し再度作業を行ってください。";
			return false;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->{$this->tableKey};
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
		} elseif ($this->db->errorCode() == "23000") {
			$this->errors[] = "キーが重複しています。";
		} else {
			$this->errors[] = "登録できませんでした。";
		}
		return ($this->db->errorCode() == "00000");
	}

	function del($id)
	{
		$q = "
				delete from ". $this->tableName. " where ". $this->tableKey. " = ". (int)$id;
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
		} else {
			$this->errors[] = "削除できませんでした。";
		}
		return ($this->db->errorCode() == "00000");
	}

	function verify($o)
	{
		//特にチェックなし
		return !$this->errors;
	}

	//排他チェック トランザクションの関係もあるからDBの接続も引数にいる。
	//トランザクションは呼び出す前にスタートさせておく。
	function haita_check($id, $db)
	{
		$q = "
			   select m_names_udatetime
				 from ". $this->tableName. "
				where ". $this->tableKey. " = ". $id. "
				  for update";

		if ($r = $db->query($q)) {
			if ($o = $r->fetch()) {
				$haita["m_names_udatetime"] = $o->m_names_udatetime;
			}
		} else {
			$e = $db->errorInfo();
			$haita["errno"] = $e[1];
			$haita["error"] = $e[2];
		}
		return $haita;
	}

	function set_columns($o)
	{
		$columns = array();
		$columns["m_names_kbn"] = "'". addslashes($o->m_names_kbn). "'";
		$columns["m_names_nm"] = "'". addslashes($o->m_names_nm). "'";
		$columns["m_names_note"] = "'". addslashes($o->m_names_note). "'";
		$columns["m_names_free_area_1"] = "'". addslashes($o->m_names_free_area_1). "'";
		$columns["m_names_free_area_2"] = "'". addslashes($o->m_names_free_area_2). "'";
		$columns["m_names_free_area_3"] = "'". addslashes($o->m_names_free_area_3). "'";
		$columns["m_names_free_area_4"] = "'". addslashes($o->m_names_free_area_4). "'";
		$columns["m_names_free_area_5"] = "'". addslashes($o->m_names_free_area_5). "'";
		$columns["m_names_free_area_6"] = "'". addslashes($o->m_names_free_area_6). "'";
		$columns["m_names_free_area_7"] = "'". addslashes($o->m_names_free_area_7). "'";
		$columns["m_names_free_area_8"] = "'". addslashes($o->m_names_free_area_8). "'";
		$columns["m_names_free_area_9"] = "'". addslashes($o->m_names_free_area_9). "'";
		$columns["m_names_free_area_10"] = "'". addslashes($o->m_names_free_area_10). "'";
		$columns["m_names_status"] = "'". addslashes($o->m_names_status). "'";
		$columns["m_names_uuser"] = "'". addslashes($o->m_names_uuser). "'";
		$columns["m_names_udatetime"] = "now()";

		//空白時はDBのデフォルト値、もしくは元々入っていた値を使う
		if (strlen($o->m_names_disp_sort)) {
			$columns["m_names_disp_sort"] = "'". addslashes($o->m_names_disp_sort). "'";
		}

		return $columns;
	}
}
