<?php
class mapper_m_holiday_calendar extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_holiday_calendar";
		$this->tableKey = "m_holiday_calendar_id";
		$this->order = array(
				 0 => "m_holiday_calendar.m_holiday_calendar_date"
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

	//休日リスト
	function holiday_list($kbn, $y)
	{
		$c = array();
		$c["m_holiday_calendar.m_holiday_calendar_kbn.num"] = $kbn;
		$c["m_holiday_calendar.m_holiday_calendar_y.num"] = $y;
		$c["limit"] = constant::$no_limit;

		$rows = array();
		$rows = $this->search($c);

		$holiday = array();
		foreach ($rows as $k => $v) {
			$holiday[] = $v->m_holiday_calendar_date;
		}

		return $holiday;
	}
}
