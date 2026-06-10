<?php
class mapper_t_order_yojo extends _mapper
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

		//指定条件で合計枚数を取得
		$q = "
				select sum(t_order_d.t_order_d_ps) as total_t_order_d_ps
				  from t_order_h
			inner join t_order_d
					on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id
						". $where_str;
		$s = $this->db->query($q);
		$o = $s->fetch();
		$this->total_t_order_d_ps = $o->total_t_order_d_ps;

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

		//メール送信情報を取得
		//結合が増えすぎると複雑になっていくので別途取得
		$rows = array();
		$q = "
				select
					   a.t_order_meta_h_h_id
					  ,a.t_order_meta_h_value

				  from t_order_meta_h a

				 where a.t_order_meta_h_key = 'yojo_org_mail_send'
				   and a.t_order_meta_h_h_id in (". $ids. ")";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		$this->yojo_org_mail_send_ids = $rows;

		//idを元に必要なデータを取得
		$rows = array();
		if (strlen($ids)) {
			$q = "
					select SQL_CALC_FOUND_ROWS
							*
						  ,division_names.m_names_nm division_names
						  ,destination_names.m_names_nm destination_names
					  from t_order_h
				inner join t_order_d
						on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id

				inner join m_product
						on t_order_d.t_order_d_product_id = m_product.m_product_id

				inner join m_client
						on t_order_h.t_order_h_client_id = m_client.m_client_id

				 left join m_names division_names
						on t_order_h.t_order_h_division_id = division_names.m_names_id

				 left join m_names destination_names
						on t_order_h.t_order_h_destination_id = destination_names.m_names_id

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

	function find_meta_h_list($id)
	{
		//受注ヘッダーメタ情報を取得
		$q = "
				select
					   *

				  from t_order_meta_h a

				 where a.t_order_meta_h_h_id = ". (int)$id;
		$rows = array();
		$_rows = array();
		if ($r = $this->db->query($q)) {
			$_rows = $r->fetchAll();
		}

		//メタ情報は key => value の形で欲しい
		foreach ($_rows as $k => $v) {
			$rows[$v->t_order_meta_h_key] = $v->t_order_meta_h_value;

		}

		return $rows;
	}

	//ソート順を変えたいのでオリジナルで作成
	function division_list($m_names_kbn, $status = "1")
	{
		//検索
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from m_names
				 where m_names_kbn = '". $m_names_kbn. "'";
		if ($status != "all") {
			$q .= "
					   and m_names_status = '". $status. "'";
		}
		$q .= "
				 order by
					   m_names_disp_sort
					  ,m_names_free_area_6";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}
		return $rows;
	}

	//ソート順を変えたいのでオリジナルで作成
	function destination_list($m_names_kbn, $m_names_free_area_7, $status = "1")
	{
		//検索
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from m_names
				 where m_names_kbn = '". $m_names_kbn. "'
				   and m_names_free_area_7 = '". $m_names_free_area_7. "'";
		if ($status != "all") {
			$q .= "
					   and m_names_status = '". $status. "'";
		}
		$q .= "
				 order by
					   m_names_disp_sort
					  ,m_names_free_area_6";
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

		//受注メタ情報を登録(新規登録時のみ)
		$o = $this->insert_meta_h($o);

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
	}

	function insert_meta_h($o)
	{
		//養生メール送信登録
		$columns = array();
		$columns["t_order_meta_h_h_id"] = "'". addslashes($o->t_order_h_id). "'";
		$columns["t_order_meta_h_key"] = "'yojo_org_mail_send'";
		$columns["t_order_meta_h_value"] = "'0'";

		$q = "
				insert into t_order_meta_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		//養生ReFAX送信登録
		$columns = array();
		$columns["t_order_meta_h_h_id"] = "'". addslashes($o->t_order_h_id). "'";
		$columns["t_order_meta_h_key"] = "'yojo_re_mail_send'";
		$columns["t_order_meta_h_value"] = "'0'";

		$q = "
				insert into t_order_meta_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);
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
		$columns["t_order_h_production_factory_id"] = "'". addslashes($o->t_order_h_production_factory_id). "'";
		$columns["t_order_h_division_id"] = "'". addslashes($o->t_order_h_division_id). "'";
		$columns["t_order_h_destination_id"] = "'". addslashes($o->t_order_h_destination_id). "'";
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
		$columns["t_order_d_unit_price"] = "'". addslashes($o->t_order_d_unit_price[$n]). "'";
		$columns["t_order_d_note"] = "'". addslashes($o->t_order_d_note[$n]). "'";

		//外箱は無いので処理済みで登録
		$columns["t_order_d_sotobako_flg"] = 1;

		return $columns;
	}

	function verify($o, $fo)
	{
		//取引先
		if (!strlen($o->t_order_h_client_id)) {
			$this->errors[] = "メーカーを選択してください。";
		}

		//商品ps
		$f = false;
//		foreach ($o->t_order_d_product_id as $k => $v) {
		foreach ($o->t_order_d_ps as $k => $v) {
			if (strlen($v)) {
				$f = true;
				break;
			}
		}
		if (!$f) {
			$this->errors[] = "商品psを入力してください。";
		}

		//商品cs
		$f = false;
		foreach ($o->t_order_d_cs as $k => $v) {
			if (strlen($v)) {
				$f = true;
				break;
			}
		}
		if (!$f) {
			$this->errors[] = "商品csを入力してください。";
		}

		//注文番号チェック
		if (!strlen($o->t_order_h_order_no)) {
			$this->errors[] = "注文番号を入力してください。";
		} else {
			//重複チェック
			$q = "
					select
							count(*) cnt
					  from
							t_order_h
					 where
							t_order_h_order_no = '". $o->t_order_h_order_no. "'
					   and
							t_order_h_client_id = ". $o->t_order_h_client_id;

			//新規の場合は自分自身を省く
			if (strlen($o->t_order_h_id)) {
				$q .= "
					   and
							t_order_h_id != ". $o->t_order_h_id;
			}
			$s = $this->db->query($q);
			$o = $s->fetch();

			if ((int)$o->cnt) {
				$this->errors[] = "注文番号が重複しています。";
			}
		}

		//ジューテック用チェック
		if ($o->t_order_h_client_id == "7") {
			//注文営業所チェック
			if (!strlen($o->t_order_h_division_id)) {
					$this->errors[] = "注文営業所を選択してください。";
			}

			//送り先チェック
			if (!strlen($o->t_order_h_destination_id)) {
					$this->errors[] = "送り先を選択してください。";
			}

			//ファイル情報
			if (strlen($fo->name)) {
				$path = pathinfo($fo->name);
				if ($path["extension"] != "pdf") {
					$this->errors[] = "PDFファイルを選択してください。";
				}
			}
		}

		return !$this->errors;
	}

	//ジューテック用メール送信
	function mail_send_7($o)
	{
		//メールを送信する為の準備
		require_once(__DIR__. "/../models/php_mailer.php");
		$p = new php_mailer();
		$phpmailer = $p->init();

		//通常のPDFの場合
		if ($o->pdf_kbn == "_org") {
			//送信先は4の滋賀工場固定
			$q = "
					select
						   *
					  from m_materials_supplier
					 where m_materials_supplier_id = 4";
			$_s = $this->db->query($q);
			$_o = $_s->fetch();

			//明細データを取得
			$q = "
					select
						   *
					  from t_order_h
				inner join t_order_d
						on t_order_h.t_order_h_id = t_order_d.t_order_d_h_id

					 where t_order_h.t_order_h_id = ". $o->hid;
			$_rows = array();
			if ($r = $this->db->query($q)) {
				$_rows = $r->fetchAll();
			}

			//送信内容を生成
			$send_body = "";
			foreach ($_rows as $_k => $_v) {
				//注文番号
				$send_body .= $_v->t_order_h_order_no. "\n";
				//希望納品日
				$send_body .= html::dateFormat($_v->t_order_d_kibo_noki_date, "Y年m月d日"). "\n";
				//数量
				$send_body .= $_v->t_order_d_ps. "\n";
				//送り先
				$send_body .= $_v->t_order_d_note. "\n";
			}

			//送信元表記名
			$phpmailer->FromName = "ジューテック注文メール";

			//to
			$to = $_o->m_materials_supplier_mail;
			$to = explode(",", $to);

			for ($i = 0; $i < count($to); $i++) {
			  $phpmailer->addAddress($to[$i]);
			}

			//件名
			$phpmailer->Subject = "【発注依頼】住実 床まもるくん";

			//本文
			$phpmailer->Body = $send_body;

			//ファイル添付
			$fn = cns_yojo_pdf_path. "/". $o->hid. $o->pdf_kbn. ".pdf";
			$phpmailer->addAttachment($fn);

			//送信実行
			if($phpmailer->send()) {
				//送信済みフラグを立てる
				$columns = array();
				$columns["t_order_meta_h_value"] = "'1'";

				$sets = array();
				foreach ($columns as $k => $v) {
					$sets[] = $k. " = ". $v;
				}

				$q = "
						update t_order_meta_h set ". implode(", ", $sets). "
						 where t_order_meta_h_h_id = ". (int)$o->hid. "
						   and t_order_meta_h_key = 'yojo". $o->pdf_kbn. "_mail_send'";
				$this->db->exec($q);

				//成功
				$this->messages[] = "【". $_o->m_materials_supplier_mail. "】メールの送信成功";

			} else {
				//失敗
				$this->errors[] = "【". $_o->m_materials_supplier_mail. "】メールの送信失敗";
			}
		}

		return $this;
	}
}
