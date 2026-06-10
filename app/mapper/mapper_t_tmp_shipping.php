<?php
class mapper_t_tmp_shipping extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableKey = "t_tmp_shipping_h_id";
		$this->order = array(
				 0 => "t_tmp_shipping_h.t_tmp_shipping_h_delivery_date desc
					  ,t_tmp_shipping_h.t_tmp_shipping_h_client_id
					  ,t_tmp_shipping_h.t_tmp_shipping_h_id
					  ,t_product_stock_history.t_product_stock_history_product_id"

				,1 => "t_tmp_shipping_h.t_tmp_shipping_h_delivery_date desc
					  ,t_tmp_shipping_h.t_tmp_shipping_h_client_id
					  ,t_tmp_shipping_h.t_tmp_shipping_h_id
					  ,t_product_stock_history.t_product_stock_history_product_id"


				,-1 => "t_tmp_shipping_h.t_tmp_shipping_h_delivery_date
					  ,t_tmp_shipping_h.t_tmp_shipping_h_client_id
					  ,t_tmp_shipping_h.t_tmp_shipping_h_id
					  ,t_product_stock_history.t_product_stock_history_product_id"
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
					   t_tmp_shipping_h_id

				  from t_tmp_shipping_h

			inner join t_tmp_shipping_d
					on t_tmp_shipping_h.t_tmp_shipping_h_id = t_tmp_shipping_d.t_tmp_shipping_d_h_id

			inner join t_product_stock_history
					on t_tmp_shipping_d.t_tmp_shipping_d_product_stock_history_id = t_product_stock_history.t_product_stock_history_id

						". $where_str. "
				 group by
					   t_tmp_shipping_h.t_tmp_shipping_h_id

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
			$q = "
					select
						   t_tmp_shipping_h.t_tmp_shipping_h_id
						  ,t_tmp_shipping_h.t_tmp_shipping_h_client_id
						  ,t_tmp_shipping_h.t_tmp_shipping_h_delivery_date
						  ,t_tmp_shipping_h.t_tmp_shipping_h_status
						  ,m_product.m_product_abbreviation
						  ,m_product.m_product_unit_price
						  ,m_product.m_product_iri_su
						  ,t_tmp_shipping_d.t_tmp_shipping_d_note
						  ,sum(t_tmp_shipping_d.t_tmp_shipping_d_cs) t_tmp_shipping_d_cs
					  from t_tmp_shipping_h

				inner join t_tmp_shipping_d
						on t_tmp_shipping_h.t_tmp_shipping_h_id = t_tmp_shipping_d.t_tmp_shipping_d_h_id

				inner join t_product_stock_history
						on t_tmp_shipping_d.t_tmp_shipping_d_product_stock_history_id = t_product_stock_history.t_product_stock_history_id

				inner join m_product
						on t_product_stock_history.t_product_stock_history_product_id = m_product.m_product_id


					 where t_tmp_shipping_h.t_tmp_shipping_h_id in (". $ids. ")

				  group by t_tmp_shipping_h.t_tmp_shipping_h_id
						  ,t_tmp_shipping_h.t_tmp_shipping_h_client_id
						  ,t_tmp_shipping_h.t_tmp_shipping_h_delivery_date
						  ,t_tmp_shipping_h.t_tmp_shipping_h_status
						  ,m_product.m_product_abbreviation
						  ,m_product.m_product_unit_price
						  ,m_product.m_product_iri_su
						  ,t_tmp_shipping_d.t_tmp_shipping_d_note

				  order by
							". $c["order"];
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}

		return $rows;
	}

	function find_list($id)
	{
		$q = "
				select *
				  from t_tmp_shipping_h a

			inner join t_tmp_shipping_d b
					on a.t_tmp_shipping_h_id = b.t_tmp_shipping_d_h_id

				 where a.t_tmp_shipping_h_id = ". (int)$id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}

	function find($id)
	{
		$q = "
				select *
				  from t_tmp_shipping_h a

			inner join t_tmp_shipping_d b
					on a.t_tmp_shipping_h_id = b.t_tmp_shipping_d_h_id

				 where a.t_tmp_shipping_h_id = ". (int)$id;
		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		return $o;
	}

	function insert($o)
	{
		//ヘッダー登録
		$o = $this->insert_h($o);

		//明細を削除して登録
		$o = $this->delete_insert_d($o);

		return $o;
	}

	function insert_h($o)
	{
		$columns = array();
		$columns = $this->set_columns_h($o);

		$columns["t_tmp_shipping_h_status"] = 0;
		$columns["t_tmp_shipping_h_ruser"] = "'". addslashes($o->t_tmp_shipping_h_ruser). "'";
		$columns["t_tmp_shipping_h_rdatetime"] = "now()";

		$q = "
				insert into t_tmp_shipping_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
			$o->t_tmp_shipping_h_id = $this->db->lastInsertId();
		} elseif ($this->db->errorCode() == "23000") {
			$this->errors[] = "キーが重複しています。";
		} else {
			$this->errors[] = "登録できませんでした。";
		}
		return $o;
	}

	function delete_insert_d($o)
	{
		//既存の明細データ削除
		$q = "
				delete from t_tmp_shipping_d where t_tmp_shipping_d_h_id = ". (int)$o->t_tmp_shipping_h_id;
		$this->db->exec($q);

		//出荷商品が入力されていた場合のみ登録
		$cnt = 0;
		foreach ($o->t_tmp_shipping_d_cs as $k => $v) {
			if ((int)$v) {
				$cnt++;
				$columns = array();
				$columns = $this->set_columns_d($o, $k);

				$columns["t_tmp_shipping_d_h_id"] = "'". addslashes($o->t_tmp_shipping_h_id). "'";

				$q = "
						insert into t_tmp_shipping_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);

				if ($this->db->errorCode() == "00000") {
					//OK
				} elseif ($this->db->errorCode() == "23000") {
					$this->errors[] = "キーが重複しています。";
				} else {
					$this->errors[] = "登録できませんでした。";
				}
			}
		}

		//明細件数をヘッダーにセット
		$q = "
				update t_tmp_shipping_h 
				   set t_tmp_shipping_h_d_cnt = ". $cnt. "
				 where t_tmp_shipping_h_id = ". (int)$o->t_tmp_shipping_h_id;
		$this->db->exec($q);
		return $o;
	}

	function set_columns_h($o)
	{
		$columns = array();
		$columns["t_tmp_shipping_h_client_id"] = "'". addslashes($o->t_tmp_shipping_h_client_id). "'";
		$columns["t_tmp_shipping_h_delivery_date"] = "'". addslashes($o->t_tmp_shipping_h_delivery_date). "'";
		$columns["t_tmp_shipping_h_status"] = "'". addslashes($o->t_tmp_shipping_h_status). "'";
		$columns["t_tmp_shipping_h_udatetime"] = "now()";
		$columns["t_tmp_shipping_h_uuser"] = "'". addslashes($o->t_tmp_shipping_h_uuser). "'";

		return $columns;
	}

	function set_columns_d($o, $n)
	{
		$columns = array();
		$columns["t_tmp_shipping_d_product_stock_history_id"] = "'". addslashes($n). "'";
		$columns["t_tmp_shipping_d_cs"] = "'". addslashes($o->t_tmp_shipping_d_cs[$n]). "'";
		$columns["t_tmp_shipping_d_note"] = "'". addslashes($o->t_tmp_shipping_d_note[$n]). "'";

		return $columns;
	}

	function update($o)
	{
		//ヘッダー更新
		$this->update_h($o);

		//明細を削除して登録
		$this->delete_insert_d($o);
	}

	function update_h($o)
	{
		$columns = array();
		$columns = $this->set_columns_h($o);

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		//更新処理
		$q = "
				update t_tmp_shipping_h set ". implode(", ", $sets). " where t_tmp_shipping_h_id = ". (int)$o->t_tmp_shipping_h_id;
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

	function verify($o)
	{
		//仮登録なのでエラーチェックはしない
		return !$this->errors;
	}
}
