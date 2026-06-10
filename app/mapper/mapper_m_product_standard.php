<?php
class mapper_m_product_standard extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "m_product_standard";
		$this->tableKey = "m_product_standard_id";
		$this->order = array(
				 0 => "m_product_standard.m_product_standard_id"

				,1 => "m_product_standard.m_product_standard_id desc"

				,-1 => "m_product_standard.m_product_standard_id"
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
	function standard_list()
	{
		$rows = $this->search(array());

		$l = array();
		foreach ($rows as $k => $v) {
			$l[$v->m_product_standard_id] = "グループ_". $v->m_product_standard_id;
		}
		return $l;
	}

	//片段・積層規格入力
	function standard_kikaku_size_update($o)
	{
		$columns = array();
		$columns["m_product_standard_katadan_kikaku"] = "'". addslashes($o->m_product_standard_katadan_kikaku). "'";
		$columns["m_product_standard_katadan_size"] = "'". addslashes($o->m_product_standard_katadan_size). "'";
		$columns["m_product_standard_block_size"] = "'". addslashes($o->m_product_standard_block_size). "'";
		$columns["m_product_standard_sekiso_su"] = "'". addslashes($o->m_product_standard_sekiso_su). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->m_product_standard_id;
		$this->db->exec($q);
	}
}
