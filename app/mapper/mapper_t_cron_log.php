<?php
class mapper_t_cron_log extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "t_cron_log";
		$this->tableKey = "t_cron_log_id";
		$this->order = array(
				 0 => "t_cron_log.t_cron_log_id desc"

				,1 => "t_cron_log.t_cron_log_id"

				,-1 => "t_cron_log.t_cron_log_id desc"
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

	function find($t_cron_log_id)
	{
		//main
		$q = "
				select
						*
				  from
						". $this->tableName. "
				 where
						". $this->tableKey. " = ". (int)$t_cron_log_id;

		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		return $o;
	}
}
