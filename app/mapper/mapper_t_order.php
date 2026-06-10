<?php
class mapper_t_order extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->tableKey = "t_order_h_id";
		$this->order = array(
				 0 => "t_order_h.t_order_h_issue_date desc, t_order_h.t_order_h_id desc"

				,1 => "t_order_h.t_order_h_issue_date desc, t_order_h.t_order_h_id desc"

				,-1 => "t_order_h.t_order_h_issue_date"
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
					   t_order_h_id
				  from t_order_h
			inner join t_order_d
					on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id
						". $where_str. "
				 group by
					   t_order_h.t_order_h_id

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

		//期間計画情報を取得
		//結合してまとめて取得しようとしたがnullなど含み複雑になるため別途取得
		$q = "
				select
					   a.t_order_h_id
					  ,d.t_period_plan_h_id
					  ,d.t_period_plan_h_weekly_work_plan_id

				  from t_order_h a
			inner join t_order_d b
					on a.t_order_h_id = b.t_order_d_h_id

			inner join t_period_plan_d c
					on b.t_order_d_id = c.t_period_plan_d_order_d_id

			inner join t_period_plan_h d
					on c.t_period_plan_d_h_id = d.t_period_plan_h_id

				 where a.t_order_h_id in (". $ids. ")
				   and d.t_period_plan_h_status = 1

			  group by
					   a.t_order_h_id
					  ,d.t_period_plan_h_id
					  ,d.t_period_plan_h_weekly_work_plan_id";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		$this->order_ids = $rows;

		//週間作業予定情報を取得
		$q = "
				select
					   a.t_order_h_id
					  ,e.t_weekly_work_plan_o_h_id

				  from t_order_h a
			inner join t_order_d b
					on a.t_order_h_id = b.t_order_d_h_id

			inner join t_period_plan_d c
					on b.t_order_d_id = c.t_period_plan_d_order_d_id

			inner join t_period_plan_h d
					on c.t_period_plan_d_h_id = d.t_period_plan_h_id

			inner join t_weekly_work_plan_o e
					on d.t_period_plan_h_id = e.t_weekly_work_plan_o_period_plan_h_id

			inner join t_weekly_work_plan_h f
					on e.t_weekly_work_plan_o_h_id = f.t_weekly_work_plan_h_id

				 where a.t_order_h_id in (". $ids. ")
				   and a.t_order_h_status = 1
				   and d.t_period_plan_h_status = 1
				   and f.t_weekly_work_plan_h_status = 1

			  group by a.t_order_h_id
					  ,e.t_weekly_work_plan_o_h_id";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		$this->weekly_work_plan_ids = $rows;

		//idを元に必要なデータを取得
		$rows = array();
		if (strlen($ids)) {
			$q = "
					select SQL_CALC_FOUND_ROWS
							*
					  from t_order_h
				inner join t_order_d
						on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id

				inner join m_product
						on t_order_d.t_order_d_product_id = m_product.m_product_id

				inner join m_client
						on t_order_h.t_order_h_client_id = m_client.m_client_id

					 where t_order_h.t_order_h_id in (". $ids. ")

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
						t_order_h
				 where
						t_order_h_id = ". (int)$id;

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
					  from t_order_h
				inner join t_order_d
						on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id

				inner join m_product
						on t_order_d.t_order_d_product_id = m_product.m_product_id

				inner join m_client
						on t_order_h.t_order_h_client_id = m_client.m_client_id

					 where t_order_h_id = ". (int)$id;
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

		//受注明細を削除して登録
		$o = $this->delete_insert_d($o);

		//資材の発注漏れが無いかチェックする
		$this->check_material_leak($o);

		return $o;
	}

	function insert_h($o)
	{
		$columns = array();
		$columns = $this->set_columns_h($o);

		$columns["t_order_h_ruser"] = "'". addslashes($o->t_order_h_ruser). "'";
		$columns["t_order_h_rdatetime"] = "now()";

		$q = "
				insert into t_order_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		if ($this->db->errorCode() == "00000") {
			//OK
			$o->t_order_h_id = $this->db->lastInsertId();
		} elseif ($this->db->errorCode() == "23000") {
			$this->errors[] = "キーが重複しています。";
		} else {
			$this->errors[] = "登録できませんでした。";
		}
		return $o;
	}

	function delete_insert_d($o)
	{
//////		//既存の明細データ削除
//////		$q = "
//////				delete from t_order_d where t_order_d_h_id = ". (int)$o->t_order_h_id;
//////		$this->db->exec($q);
//////
//////		//商品が入力されていた場合のみ登録
//////		$cnt = 0;
//////		foreach ($o->t_order_d_product_id as $k => $v) {
//////			if (strlen($v)) {
//////				$cnt++;
//////				$columns = array();
//////				$columns = $this->set_columns_d($o, $k);
//////
//////				$columns["t_order_d_h_id"] = "'". addslashes($o->t_order_h_id). "'";
//////
//////				$q = "
//////						insert into t_order_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
//////				$this->db->exec($q);
//////
//////				if ($this->db->errorCode() == "00000") {
//////					//OK
//////				} elseif ($this->db->errorCode() == "23000") {
//////					$this->errors[] = "キーが重複しています。";
//////				} else {
//////					$this->errors[] = "登録できませんでした。";
//////				}
//////			}
//////		}

		$cnt = 0;
		foreach ($o->t_order_d_product_id as $k => $v) {
			$q = "";
			if (strlen($v)) {
				//商品が入力されていた場合
				$cnt++;

				$columns = array();
				$columns = $this->set_columns_d($o, $k);

				$columns["t_order_d_h_id"] = "'". addslashes($o->t_order_h_id). "'";

				if (strlen($o->t_order_d_id[$k])) {
					//更新
					$sets = array();
					foreach ($columns as $_k => $_v) {
						$sets[] = $_k. " = ". $_v;
					}

					$q = "
							update t_order_d set ". implode(", ", $sets). " where t_order_d_id = ". (int)$o->t_order_d_id[$k];
					$this->db->exec($q);
				} else {
					//登録
					$q = "
							insert into t_order_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
					$this->db->exec($q);
					//明細idを設定
					$o->t_order_d_id[$k] = $this->db->lastInsertId();
				}
			} else {
				//入力されていない場合、注文明細として登録されていたデータを消す
				if (strlen($o->t_order_d_id[$k])) {
					$q = "
							delete from t_order_d where t_order_d_id = ". (int)$o->t_order_d_id[$k];
					$this->db->exec($q);
				}
			}
		}

		//明細件数をヘッダーにセット
		$q = "
				update t_order_h 
				   set t_order_h_d_cnt = ". $cnt. "
				 where t_order_h_id = ". (int)$o->t_order_h_id;
		$this->db->exec($q);

		return $o;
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
				update t_order_h set ". implode(", ", $sets). " where t_order_h_id = ". (int)$o->t_order_h_id;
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
		if (!($haita_kekka["t_order_h_udatetime"] == $o->t_order_h_udatetime)){
			$this->errors[] = "他で情報が変更されています";
			$this->errors[] = "読込直し再度作業を行ってください。";
			return false;
		}

		//受注ヘッダー更新
		$this->update_h($o);

		//受注明細を削除して登録
		$this->delete_insert_d($o);

		//資材の発注漏れが無いかチェックする
		$this->check_material_leak($o);
	}

	//資材の発注漏れが無いかチェックする
	function check_material_leak($o)
	{
		//資材タイプ
		$material_type = array(
								3		//外箱
								);

		foreach ($material_type as $k_1 => $v_1) {
			//資材タイプ毎に既に発注漏れが無いかをチェック
			$q = "
					select
						   max(a.t_material_order_history_h_end_day) t_material_order_history_h_end_day
					  from t_material_order_history_h a
					 where a.t_material_order_history_h_type = ". $v_1. "
					   and t_material_order_history_h_exec_flg = 0";
			$_s = $this->db->query($q);
			$_o = $_s->fetch();
			if ($_o === false) {
				$_o = new stdClass();
			}

			$d_f = true;
			foreach ($o->t_order_d_kibo_noki_date as $k_2 => $v_2) {
				//登録済みのデータを削除(資材タイプごとに1回のみ)
				if ($d_f) {
					$q = "
							delete from t_material_leak_order
							 where t_material_leak_order_order_h_id = ". $o->t_order_h_id. "
							   and t_material_leak_order_type = ". $v_1;
					$this->db->exec($q);

					$d_f = false;
				}

				//入力されている納期をチェック
				if (strlen($v_2)) {
					//既に納期が過ぎているデータは何もしない
					if (strtotime(date("Y-m-d")) < strtotime($v_2)) {
						//発注が間に合わなかった資材を登録
						if ((strtotime($_o->t_material_order_history_h_end_day)) >= strtotime($v_2)) {

							//外箱のチェックで処理済みフラグが立っていないデータ
							if (($v_1 == 3) && (!$o->t_order_d_sotobako_flg[$k_2])) {
								//発注漏れデータを登録
								$columns = array();
								$columns["t_material_leak_order_order_h_id"] = "'". addslashes($o->t_order_h_id). "'";
								$columns["t_material_leak_order_order_d_id"] = "'". addslashes($o->t_order_d_id[$k_2]). "'";
								$columns["t_material_leak_order_product_id"] = "'". addslashes($o->t_order_d_product_id[$k_2]). "'";
								$columns["t_material_leak_order_noki_date"] = "'". addslashes($o->t_order_d_kibo_noki_date[$k_2]). "'";
								$columns["t_material_leak_order_ps"] = "'". addslashes($o->t_order_d_ps[$k_2]). "'";
								$columns["t_material_leak_order_cs"] = "'". addslashes($o->t_order_d_cs[$k_2]). "'";
								$columns["t_material_leak_order_type"] = "'". addslashes($v_1). "'";
								$columns["t_material_leak_order_process_flg"] = 0;
								$columns["t_material_leak_order_rdatetime"] = "now()";

								$q = "
										insert into t_material_leak_order (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
								$this->db->exec($q);
							}
						}
					}
				}
			}
		}
	}

	//排他チェック トランザクションの関係もあるからDBの接続も引数にいる。
	//トランザクションは呼び出す前にスタートさせておく。
	function haita_check($id, $db)
	{
		$q = "
			   select t_order_h_udatetime
				 from t_order_h
				where t_order_h_id = ". (int)$id. "
				  for update";

		if ($r = $db->query($q)) {
			if ($o = $r->fetch()) {
				$haita["t_order_h_udatetime"] = $o->t_order_h_udatetime;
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
		$columns["t_order_h_order_no"] = "'". addslashes($o->t_order_h_order_no). "'";
		$columns["t_order_h_kbn"] = "'". addslashes($o->t_order_h_kbn). "'";
		$columns["t_order_h_status"] = "'". addslashes($o->t_order_h_status). "'";
		$columns["t_order_h_client_id"] = "'". addslashes($o->t_order_h_client_id). "'";
		$columns["t_order_h_issue_date"] = "'". addslashes($o->t_order_h_issue_date). "'";
		$columns["t_order_h_note"] = "'". addslashes($o->t_order_h_note). "'";
		$columns["t_order_h_d_cnt"] = "'". addslashes($o->t_order_h_d_cnt). "'";
		$columns["t_order_h_udatetime"] = "now()";
		$columns["t_order_h_uuser"] = "'". addslashes($o->t_order_h_uuser). "'";

		return $columns;
	}

	function set_columns_d($o, $n)
	{
		$columns = array();
		$columns["t_order_d_kibo_noki_date"] = "'". addslashes($o->t_order_d_kibo_noki_date[$n]). "'";
		$columns["t_order_d_seisan_shuryo_date"] = "'". addslashes($o->t_order_d_seisan_shuryo_date[$n]). "'";
		$columns["t_order_d_product_id"] = "'". addslashes($o->t_order_d_product_id[$n]). "'";
		$columns["t_order_d_ps"] = "'". addslashes($o->t_order_d_ps[$n]). "'";
		$columns["t_order_d_cs"] = "'". addslashes($o->t_order_d_cs[$n]). "'";
		$columns["t_order_d_note"] = "'". addslashes($o->t_order_d_note[$n]). "'";

		return $columns;
	}

	function change_order_h($o)
	{
		$columns = array();
		$columns["t_order_h_note"] = "'". addslashes($o->t_order_h_note). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update t_order_h set ". implode(", ", $sets). " where t_order_h_id = ". (int)$o->t_order_h_id;
		$this->db->exec($q);
	}

	function verify($o)
	{
		//取引先
		if (!strlen($o->t_order_h_client_id)) {
			$this->errors[] = "メーカーを選択してください。";
		}

		//商品選択
		$f = false;
		foreach ($o->t_order_d_product_id as $k => $v) {
			if (strlen($v)) {
				$f = true;
				break;
			}
		}
		if (!$f) {
			$this->errors[] = "商品を選択してください。";
		}

		//希望納期
		foreach ($o->t_order_d_kibo_noki_date as $k => $v) {
			if (strlen($v)) {
				//納期が過ぎているデータが無いかチェック
				if (strtotime(date("Y-m-d")) >= strtotime($v)) {
					$this->errors[] = $v. " 納期を確認してください。";
				}
			}
		}

		return !$this->errors;
	}
}
