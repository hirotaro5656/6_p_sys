<?php
class mapper_m_client extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_client";
		$this->tableKey = "m_client_id";
		$this->order = array(
				 0 => "m_client.m_client_id"

				,1 => "m_client.m_client_id desc"

				,-1 => "m_client.m_client_id"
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

	function find($id)
	{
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

		return $o;
	}

	//プルダウン用のリストを作成
	function client_list()
	{
		$rows = $this->search(array());

		$l = array();
		foreach ($rows as $k => $v) {
			$l[$v->m_client_id] = $v->m_client_nm;
		}
		return $l;
	}
}
