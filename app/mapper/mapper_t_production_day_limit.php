<?php
class mapper_t_production_day_limit extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "t_production_day_limit";
		$this->tableKey = "t_production_day_limit_id";
		$this->order = array(
				 0 => "t_production_day_limit.t_production_day_limit_machine_kbn
					  ,t_production_day_limit.t_production_day_limit_priority"

				,1 => "t_production_day_limit.t_production_day_limit_priority desc"

				,-1 => "t_production_day_limit.t_production_day_limit_priority"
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

	//一日の上限数入力
	function standard_limit_update($o)
	{
		$columns = array();
		$columns["t_production_day_limit_su"] = "'". addslashes($o->t_production_day_limit_su). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->t_production_day_limit_id;
		$this->db->exec($q);
	}
}
