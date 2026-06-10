<?php
class mapper_t_production_setting extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "t_production_setting";
		$this->tableKey = "t_production_setting_id";
		$this->order = array(
				 0 => "t_production_setting.t_production_setting_id"

				,1 => "t_production_setting.t_production_setting_id desc"

				,-1 => "t_production_setting.t_production_setting_id"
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
				  from t_production_setting
			inner join m_product
					on t_production_setting.t_production_setting_product_id = m_product.m_product_id

			inner join m_product_standard
			 	 	on m_product.m_product_product_standard_id = m_product_standard.m_product_standard_id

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

	//商品コードをもとにデータを検索
	function product_find($product_id)
	{
		$c = array();
		$c["t_production_setting.t_production_setting_product_id.num"] = (int)$product_id;
		$s = $this->search($c);

		$o = new stdClass();
		if (count($s)) {
			$o = $s[0];
		}
		return $o;
	}

	//商品規格をもとにデータを検索
	function standard_list($standard_id)
	{
		$c = array();
		$c["m_product.m_product_product_standard_id.num"] = (int)$standard_id;
		$r = $this->search($c);

		$rows = $r;
		return $rows;
	}

	//リードタイム系入力
	function lead_time_update($o)
	{
		$columns = array();
		$columns["t_production_setting_product_complete_date"] = "'". addslashes($o->t_production_setting_product_complete_date). "'";
		$columns["t_production_setting_owned_days"] = "'". addslashes($o->t_production_setting_owned_days). "'";
		$columns["t_production_setting_product_lead_time"] = "'". addslashes($o->t_production_setting_product_lead_time). "'";
		$columns["t_production_setting_next_create_date"] = "'". addslashes($o->t_production_setting_next_create_date). "'";
		$columns["t_production_setting_katadan_lead_time"] = "'". addslashes($o->t_production_setting_katadan_lead_time). "'";
		$columns["t_production_setting_katadan_date"] = "'". addslashes($o->t_production_setting_katadan_date). "'";
		$columns["t_production_setting_sekiso_lead_time"] = "'". addslashes($o->t_production_setting_sekiso_lead_time). "'";
		$columns["t_production_setting_sekiso_date"] = "'". addslashes($o->t_production_setting_sekiso_date). "'";
		$columns["t_production_setting_cut_lead_time"] = "'". addslashes($o->t_production_setting_cut_lead_time). "'";
		$columns["t_production_setting_cut_date"] = "'". addslashes($o->t_production_setting_cut_date). "'";
		$columns["t_production_setting_set_lead_time"] = "'". addslashes($o->t_production_setting_set_lead_time). "'";
		$columns["t_production_setting_set_date"] = "'". addslashes($o->t_production_setting_set_date). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->t_production_setting_id;
		$this->db->exec($q);
	}

	//生産系入力
	function production_update($o)
	{
		$columns = array();
		$columns["t_production_setting_production_number"] = "'". addslashes($o->t_production_setting_production_number). "'";
		$columns["t_production_setting_katadan_maisu"] = "'". addslashes($o->t_production_setting_katadan_maisu). "'";
		$columns["t_production_setting_sekiso_block_su"] = "'". addslashes($o->t_production_setting_sekiso_block_su). "'";
		$columns["t_production_setting_cut_su"] = "'". addslashes($o->t_production_setting_cut_su). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update ". $this->tableName. " set ". implode(", ", $sets). " where ". $this->tableKey. " = ". (int)$o->t_production_setting_id;
		$this->db->exec($q);
	}
}
