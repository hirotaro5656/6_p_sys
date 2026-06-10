<?php
class mapper_t_product_stock_history extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableName = "t_product_stock_history";
		$this->tableKey = "t_product_stock_history_id";
		$this->order = array(
				 0 => "m_product.m_product_client_id
					  ,m_product.m_product_abbreviation
					  ,t_product_stock_history.t_product_stock_history_lot_no desc"

				,1 => "m_product.t_product_stock_history_id desc
					  ,m_product.m_product_abbreviation
					  ,t_product_stock_history.t_product_stock_history_lot_no desc"

				,-1 => "m_product.t_product_stock_history_id
					  ,m_product.m_product_abbreviation
					  ,t_product_stock_history.t_product_stock_history_lot_no desc"
			);
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		//検索条件をセット
		$where = array();
		$where = common::set_where($c);

		//在庫数が0のデータは省く
		$where[] = "t_product_stock_history.t_product_stock_history_cs != 0";

		if ($where) {
			$where_str = "where ". implode(" and ", $where);
		}

		//現存在庫すべて表示
		$q = "
				select SQL_CALC_FOUND_ROWS
					   t_product_stock_history.t_product_stock_history_product_id

				  from t_product_stock_history
			inner join m_product
					on t_product_stock_history.t_product_stock_history_product_id = m_product.m_product_id

				". $where_str. "

			  group by t_product_stock_history_product_id

  			  order by
						". $c["order"]. "
				 limit
						". $c["limit"]. "
				offset
						". $c["offset"];
		$rows = array();
		if ($r = $this->db->query($q)) {
			//ここだけ特別でidを配列でもらう
			$rows = $r->fetchAll(PDO::FETCH_COLUMN);
		}
		$ids = implode(",", $rows);

		//総件数
		if ($r = $this->db->no_log_query("select found_rows()")) {
			$this->search_count = $r->fetchColumn(0);
		}

		//idを元に必要なデータを取得
		$rows = array();
		if (strlen($ids)) {
			//現存在庫すべて表示
			$q = "
					select
						   t_product_stock_history.t_product_stock_history_id
						  ,t_product_stock_history.t_product_stock_history_product_id
						  ,m_product.m_product_abbreviation
						  ,m_product.m_product_unit_price
						  ,m_product.m_product_iri_su
						  ,t_product_stock_history.t_product_stock_history_lot_no
						  ,t_product_stock_history.t_product_stock_history_cs
						  ,smr.product_cnt
						  ,smr.t_product_stock_history_cs smr_t_product_stock_history_cs

					  from t_product_stock_history

  				inner join m_product
						on t_product_stock_history.t_product_stock_history_product_id = m_product.m_product_id

				inner join (
							-- 商品毎のサマリを算出
							select
								   s.t_product_stock_history_product_id
								  ,count(s.t_product_stock_history_product_id) product_cnt
								  ,sum(s.t_product_stock_history_cs) t_product_stock_history_cs

							  from t_product_stock_history s
							 where s.t_product_stock_history_cs != 0
							   and s.t_product_stock_history_product_id in (". $ids. ")

						  group by s.t_product_stock_history_product_id
						   ) smr
						on t_product_stock_history.t_product_stock_history_product_id = smr.t_product_stock_history_product_id

					 where t_product_stock_history.t_product_stock_history_cs != 0
					 order by
								". $c["order"];
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}

		return $rows;
	}
}
