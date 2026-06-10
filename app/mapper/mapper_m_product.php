<?php
class mapper_m_product extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_product";
		$this->tableKey = "m_product_id";
		$this->order = array(
				 0 => "m_product.m_product_id"

				,1 => "m_product.m_product_id desc"
				,2 => "m_product.m_product_sort"

				,-1 => "m_product.m_product_id"
				,-2 => "m_product.m_product_sort desc"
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

	//プルダウン用のリストを作成(名称)
	function product_nm_list($id)
	{
		return $this->product_list($id, "nm");
	}

	//プルダウン用のリストを作成(略称)
	function product_abbreviation_list($id)
	{
		return $this->product_list($id, "abbreviation");
	}

	//プルダウン用のリストを作成
	function product_list($id, $nm)
	{
		$c = array();
		$c["m_product.m_product_client_id.num"] = (int)$id;
		$c["m_product.m_product_status.num"] = 1;
		$c["order"] = 2;
		$c["limit"] = constant::$no_limit;
		$rows = $this->search($c);

		$l = array();
		foreach ($rows as $k => $v) {
			$l[$v->m_product_id] = $v->{"m_product_". $nm};
		}
		return $l;
	}

	function production_update($o)
	{
		$columns = array();
		$columns["m_product_core_su"] = "'". addslashes($o->m_product_core_su). "'";
		$columns["m_product_cut_su"] = "'". addslashes($o->m_product_cut_su). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->m_product_id;
		$this->db->exec($q);
	}

	function product_info_update($o)
	{
		$columns = array();
		$columns["m_product_note"] = "'". addslashes($o->m_product_note). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->m_product_id;
		$this->db->exec($q);
	}
}
