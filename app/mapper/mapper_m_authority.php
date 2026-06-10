<?php
class mapper_m_authority extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_authority";
		$this->tableKey = "m_authority_id";
		$this->order = array(
				 0 => "m_authority.m_authority_sort"

				,1 => "m_authority.m_authority_id"
				,2 => "m_authority.m_authority_path"
				,3 => "m_authority.m_authority_name"
				,4 => "m_authority.m_authority_is_dir"
				,5 => "m_authority.m_authority_is_status"
				,6 => "m_authority.m_authority_access_flg"
				,7 => "m_authority.m_authority_sort"

				,-1 => "m_authority.m_authority_id desc"
				,-2 => "m_authority.m_authority_path desc"
				,-3 => "m_authority.m_authority_name desc"
				,-4 => "m_authority.m_authority_is_dir desc"
				,-5 => "m_authority.m_authority_is_status desc"
				,-6 => "m_authority.m_authority_access_flg desc"
				,-7 => "m_authority.m_authority_sort desc"
			);
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		$where = array();
		if ($c["m_authority.m_authority_id"]) {
			$where[] = "m_authority.m_authority_id = ". (int)$c["m_authority.m_authority_id"];
		}
		if ($c["m_authority.m_authority_code"]) {
			$where[] = "m_authority.m_authority_code = '". addslashes($c["m_authority.m_authority_code"]). "'";
		}
		if ($c["m_authority.m_authority_name"]) {
			$where[] = "m_authority.m_authority_name like '%". addslashes($c["m_authority.m_authority_name"]). "%'";
		}
		if ($where) {
			$where_str ="where ". implode(" and ", $where);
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
					". $c["offset"]. "";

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

	function page_list() {
		//検索
		$q = "
				select
						*
				  from ". $this->tableName. "
				 where m_authority_is_dir = 0
				   and m_authority_admin_disp_flg = 0
				   and m_authority_id not in ('/index'
				    						, '/login'
				    						, '/logout'
				    						, '/account/settings'
				    						, '/system_setting/m_names'
				    						, '/system_setting/m_user')";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		return $rows;
	}
}
