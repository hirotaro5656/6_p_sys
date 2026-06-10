<?php
class mapper_t_daily_report extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableKey = "t_daily_report_h_id";
		$this->order = array(
				 0 => "t_daily_report_h.t_daily_report_h_client_working_date desc, t_daily_report_h.t_daily_report_h_id desc"

				,1 => "t_daily_report_h.t_daily_report_h_client_working_date desc, t_daily_report_h.t_daily_report_h_id desc"

				,-1 => "t_daily_report_h.t_daily_report_h_client_working_date"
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
					   t_daily_report_h_id
				  from t_daily_report_h

			inner join t_daily_report_d
					on t_daily_report_h.t_daily_report_h_id = t_daily_report_d.t_daily_report_d_h_id
						". $where_str. "
				 group by
					   t_daily_report_h.t_daily_report_h_id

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
					select SQL_CALC_FOUND_ROWS
							*
					  from t_daily_report_h

				inner join t_daily_report_d
						on t_daily_report_h.t_daily_report_h_id = t_daily_report_d.t_daily_report_d_h_id

				inner join m_product
						on t_daily_report_d.t_daily_report_d_product_id = m_product.m_product_id

				inner join m_client
						on t_daily_report_h.t_daily_report_h_client_id = m_client.m_client_id

					 where t_daily_report_h.t_daily_report_h_id in (". $ids. ")

					 order by
							". $c["order"];
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}

		return $rows;
	}

	function find_h($id)
	{
		//main
		$q = "
				select
						*
				  from
						t_daily_report_h
				 where
						t_daily_report_h_id = ". (int)$id;

		$s = $this->db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}

		return $o;
	}

	function find_list($id)
	{
		$q = "
					select SQL_CALC_FOUND_ROWS
							*
					  from t_daily_report_h
				inner join t_daily_report_d
						on t_daily_report_h.t_daily_report_h_id = t_daily_report_d.t_daily_report_d_h_id

				inner join m_product
						on t_daily_report_d.t_daily_report_d_product_id = m_product.m_product_id

				inner join m_client
						on t_daily_report_h.t_daily_report_h_client_id = m_client.m_client_id

					 where t_daily_report_h_id = ". (int)$id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}

	function insert($o)
	{
		//受注ヘッダー登録
		$o = $this->insert_h($o);

		//追加された受注明細を登録
		$zaiko = $this->insert_d($o);

		//在庫数操作
		$this->change_stock($zaiko);

		return $o;
	}

	function insert_h($o)
	{
		$columns = array();
		$columns = $this->set_columns_h($o);

		$columns["t_daily_report_h_ruser"] = "'". addslashes($o->t_daily_report_h_ruser). "'";
		$columns["t_daily_report_h_rdatetime"] = "now()";

		$q = "
				insert into t_daily_report_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
			$o->t_daily_report_h_id = $this->db->lastInsertId();
		} elseif ($this->db->errorCode() == "23000") {
			$this->errors[] = "キーが重複しています。";
		} else {
			$this->errors[] = "登録できませんでした。";
		}
		return $o;
	}

	function insert_d($o)
	{
		//画面では商品情報の変更はさせない。
		//新規データのみ登録を行う
		$cnt = 0;

		$zaiko = array();

		foreach ($o->t_daily_report_d_product_id as $k => $v) {
			//商品コードがあり、新規データの場合(d_idが無い)のみ登録
			if ((strlen($v)) && (!strlen($o->t_daily_report_d_id[$k]))) {
				$cnt++;
				$columns = array();
				$columns = $this->set_columns_d($o, $k);

				$columns["t_daily_report_d_h_id"] = "'". addslashes($o->t_daily_report_h_id). "'";

				$q = "
						insert into t_daily_report_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);

				if ($this->db->errorCode() == "00000") {
					//OK
				} elseif ($this->db->errorCode() == "23000") {
					$this->errors[] = "キーが重複しています。";
				} else {
					$this->errors[] = "登録できませんでした。";
				}

				//この3つを返す
				$_zaiko = new stdClass();
				$_zaiko->t_daily_report_d_product_id = $o->t_daily_report_d_product_id[$k];
				$_zaiko->t_daily_report_d_lot_no = $o->t_daily_report_d_lot_no[$k];
				$_zaiko->t_daily_report_d_cs = $o->t_daily_report_d_cs[$k];

				$zaiko[] = $_zaiko;

			//商品コードがあり、更新データの場合
			} elseif ((strlen($v)) && (strlen($o->t_daily_report_d_id[$k]))) {
				$columns = array();
				$columns = $this->set_columns_d($o, $k);

				$sets = array();
				foreach ($columns as $_k => $_v) {
					$sets[] = $_k. " = ". $_v;
				}

				//更新処理
				$q = "
						update t_daily_report_d set ". implode(", ", $sets). " where t_daily_report_d_id = ". (int)$o->t_daily_report_d_id[$k];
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
				update t_daily_report_h 
				   set t_daily_report_h_d_cnt = t_daily_report_h_d_cnt + ". $cnt. "
				 where t_daily_report_h_id = ". (int)$o->t_daily_report_h_id;
		$this->db->exec($q);

		return $zaiko;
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
				update t_daily_report_h set ". implode(", ", $sets). " where t_daily_report_h_id = ". (int)$o->t_daily_report_h_id;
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

	function update($o)
	{
		//排他チェック
		$haita_kekka = $this->haita_check($o->{$this->tableKey}, $this->db);
		if ($haita_kekka["errno"] != "") {
			$this->errors[] = "【". $haita_kekka["errno"]. "】". $haita_kekka["error"];
			$this->errors[] = "しばらくたってから再度作業を行ってください。";
			return false;
		}
		if (!($haita_kekka["t_daily_report_h_udatetime"] == $o->t_daily_report_h_udatetime)){
			$this->errors[] = "他で情報が変更されています";
			$this->errors[] = "読込直し再度作業を行ってください。";
			return false;
		}

		//受注ヘッダー更新
		$this->update_h($o);

		//追加された受注明細を登録
		$zaiko = $this->insert_d($o);

		//在庫数操作
		$this->change_stock($zaiko);
	}

	function change_stock($zaiko)
	{
		foreach ($zaiko as $k => $v) {
			$product_id = (int)$v->t_daily_report_d_product_id;
			$lot_no = trim(preg_replace("/( |　)/", "", $v->t_daily_report_d_lot_no));
			$cs = (int)$v->t_daily_report_d_cs;

			//在庫存在チェック
			$q = "
					select *
					  from t_product_stock_history
					 where t_product_stock_history_product_id = ". $product_id. "
					   and t_product_stock_history_lot_no = '". addslashes($lot_no). "'";
			$s = $this->db->query($q);
			$o = $s->fetch();

			//基本的な値をセット
			$columns = array();
			$columns["t_product_stock_history_uuser"] = "999999999";
			$columns["t_product_stock_history_udatetime"] = "now()";

			if ($o) {
				//存在時はケース数を変更
				$columns["t_product_stock_history_cs"] = "t_product_stock_history_cs + ". addslashes($cs);

				$sets = array();
				foreach ($columns as $_k => $_v) {
					$sets[] = $_k. " = ". $_v;
				}

				//更新処理
				$q = "
						update t_product_stock_history set ". implode(", ", $sets). " where t_product_stock_history_id = ". (int)$o->t_product_stock_history_id;
				$this->db->exec($q);

			} else {
				//未存在時は新規登録
				$columns["t_product_stock_history_product_id"] = "'". addslashes($product_id). "'";
				$columns["t_product_stock_history_lot_no"] = "'". addslashes($lot_no). "'";
				$columns["t_product_stock_history_cs"] = addslashes($cs);
				$columns["t_product_stock_history_ruser"] = "999999999";
				$columns["t_product_stock_history_rdatetime"] = "now()";

				$q = "
						insert into t_product_stock_history (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);
			}
		}
	}

	//排他チェック トランザクションの関係もあるからDBの接続も引数にいる。
	//トランザクションは呼び出す前にスタートさせておく。
	function haita_check($id, $db)
	{
		$q = "
			   select t_daily_report_h_udatetime
				 from t_daily_report_h
				where t_daily_report_h_id = ". (int)$id. "
				  for update";

		if ($r = $db->query($q)) {
			if ($o = $r->fetch()) {
				$haita["t_daily_report_h_udatetime"] = $o->t_daily_report_h_udatetime;
			}
		} else {
			$e = $db->errorInfo();
			$haita["errno"] = $e[1];
			$haita["error"] = $e[2];
		}
		return $haita;
	}

	function set_columns_h($o)
	{
		$columns = array();
		$columns["t_daily_report_h_client_id"] = "'". addslashes($o->t_daily_report_h_client_id). "'";
		$columns["t_daily_report_h_client_working_date"] = "'". addslashes($o->t_daily_report_h_client_working_date). "'";
		$columns["t_daily_report_h_note"] = "'". addslashes($o->t_daily_report_h_note). "'";
		$columns["t_daily_report_h_d_cnt"] = "'". addslashes($o->t_daily_report_h_d_cnt). "'";
		$columns["t_daily_report_h_status"] = "'". addslashes($o->t_daily_report_h_status). "'";

		$columns["t_daily_report_h_udatetime"] = "now()";
		$columns["t_daily_report_h_uuser"] = "'". addslashes($o->t_daily_report_h_uuser). "'";

		return $columns;
	}

	function set_columns_d($o, $n)
	{
		$columns = array();
		$columns["t_daily_report_d_product_id"] = "'". addslashes($o->t_daily_report_d_product_id[$n]). "'";
		$columns["t_daily_report_d_cs"] = "'". addslashes($o->t_daily_report_d_cs[$n]). "'";
//		$columns["t_daily_report_d_lot_no"] = "'". addslashes($o->t_daily_report_d_lot_no[$n]). "'";
//		$columns["t_daily_report_d_lot_no"] = "'". addslashes(trim(preg_replace("/( |　)/", "", $o->t_daily_report_d_lot_no[$n]))). "'";
		$columns["t_daily_report_d_lot_no"] = "'". addslashes(trim(preg_replace("/( |　)/", "", mb_convert_kana($o->t_daily_report_d_lot_no[$n], "a")))). "'";
		$columns["t_daily_report_d_note"] = "'". addslashes($o->t_daily_report_d_note[$n]). "'";

		return $columns;
	}

	function verify($o)
	{
		//取引先
		if (!strlen($o->t_daily_report_h_client_id)) {
			$this->errors[] = "メーカーを選択してください。";
		}

		//商品選択
		$f = false;
		foreach ($o->t_daily_report_d_product_id as $k => $v) {
			if (strlen($v)) {
				$f = true;
				break;
			}
		}
		if (!$f) {
			$this->errors[] = "商品を選択してください。";
		} else {
			//商品が選択されていた場合チェックする

			//ロットナンバーのチェック
			$lot_check_maker = array(
									  2,			//アイリスプラザ
									  3,			//コーチョー
									);

			if (in_array($o->t_daily_report_h_client_id, $lot_check_maker)) {
				foreach ($o->t_daily_report_d_product_id as $k => $v) {
					//商品が選択されており、ロットNoが入力されていない
					if (strlen($v) && (!strlen(trim($o->t_daily_report_d_lot_no[$k])))) {
						$this->errors[] = "ロットNoが入力されていない商品があります。";
						break;
					}
				}
			}
		}

		return !$this->errors;
	}
}
