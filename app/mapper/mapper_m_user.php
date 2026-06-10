<?php
class mapper_m_user extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_user";
		$this->tableKey = "m_user_id";
		$this->order = array(
				 0 => "m_user.m_user_account"

				,1 => "m_user.m_user_account desc"

				,-1 => "m_user.m_user_account"
			);
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		//検索条件をセット
		$where = array();
		$where = common::set_where($c);
		//管理者は出さない。
		$where[] = "m_user.m_user_id != 1";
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

	function find($id)
	{
		//管理者は出さない。
		if ($id == 1) {
			$id = 0;
		}

		//main
		$q = "
				select	*
				  from	". $this->tableName. "
				 where	". $this->tableKey. " = ". (int)$id;

		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		//auth
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from
						t_authority
				 where
						t_authority_aro = ". (int)$id;

		$s = $this->db->query($q);
		$o->trn_authorities = $s->fetchAll(PDO::FETCH_ASSOC);

		return $o;
	}

	function insert($o)
	{
		$columns = array();
		$columns = $this->set_columns($o);

		$columns["m_user_account"] = "'". addslashes($o->m_user_account). "'";
		$columns["m_user_ruser"] = "'". addslashes($o->m_user_ruser). "'";
		$columns["m_user_rdatetime"] = "now()";

		$q = "
				insert into ". $this->tableName. " (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
			$o->m_user_id = $this->db->lastInsertId();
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
		if (!($haita_kekka["m_user_udatetime"] == $o->m_user_udatetime)){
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

		//権限も削除
		$q = "
				delete from t_authority where t_authority_aro = ". (int)$id;
		$r = $this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
		} else {
			$this->errors[] = "削除できませんでした。";
		}
		return ($this->db->errorCode() == "00000");
	}

	function verify($o)
	{
		return !$this->errors;
	}

	//排他チェック トランザクションの関係もあるからDBの接続も引数にいる。
	//トランザクションは呼び出す前にスタートさせておく。
	function haita_check($id, $db)
	{
		$q = "
			   select m_user_udatetime
				 from ". $this->tableName. "
				where ". $this->tableKey. " = ". $id. "
				  for update";

		if ($r = $db->query($q)) {
			if ($o = $r->fetch()) {
				$haita["m_user_udatetime"] = $o->m_user_udatetime;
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
		$columns["m_user_password"] = "'". addslashes($o->m_user_password). "'";
		$columns["m_user_name"] = "'". addslashes($o->m_user_name). "'";
		$columns["m_user_note"] = "'". addslashes($o->m_user_note). "'";
		$columns["m_user_status"] = "'". addslashes($o->m_user_status). "'";
		$columns["m_user_uuser"] = "'". addslashes($o->m_user_uuser). "'";
		$columns["m_user_udatetime"] = "now()";

		return $columns;
	}

	function update_authority($o)
	{
		$q = "
				delete from t_authority where t_authority_aro = ". (int)$o->m_user_id;
		$r = $this->db->exec($q);
		if ($o->trn_authorities && is_array($o->trn_authorities)) {
			$aro = (int)$o->m_user_id;
			foreach ($o->trn_authorities as $v) {
				$aco = $v["t_authority_aco"];
				$q = "insert into t_authority (t_authority_aro, t_authority_aco) values (". $aro. ", '". addslashes($aco). "')";
				$r = $this->db->exec($q);
			}
		}
	}

	function m_user_account_search($m_user_account)
	{
		$q = "
				select
					    *
				  from	m_user
				 where	m_user.m_user_account = '". $m_user_account. "'";
		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		return $o;
	}
}
