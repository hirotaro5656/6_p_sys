<?php
class mapper_t_period_plan extends _mapper
{
	function __construct()
	{
		parent::__construct();
		$this->order = array(
				 0 => "t_period_plan_h.t_period_plan_h_seisan_shuryo_date desc, t_period_plan_s.t_period_plan_s_katadan_size, m_product.m_product_abbreviation"

				,1 => "t_period_plan_h.t_period_plan_h_seisan_shuryo_date desc, t_period_plan_s.t_period_plan_s_katadan_size, m_product.m_product_abbreviation"

				,-1 => "t_period_plan_h.t_period_plan_h_seisan_shuryo_date, t_period_plan_s.t_period_plan_s_katadan_size, m_product.m_product_abbreviation"
			);
	}

	function search($condition)
	{
		parent::search($condition);
		$c = $this->searchCondition;

		//検索条件をセット
		$where = array();
		$where = common::set_where($c);

		//無効のデータは表示させない
		$where[] = "t_period_plan_h_status = 1";

		if ($where) {
			$where_str = "where ". implode(" and ", $where);
		}

		//検索
		$q = "
				select SQL_CALC_FOUND_ROWS
					   t_period_plan_h_id
				  from t_period_plan_h
			inner join t_period_plan_d
					on t_period_plan_h.t_period_plan_h_id = t_period_plan_d.t_period_plan_d_h_id

			 left join t_period_plan_s
					on t_period_plan_d.t_period_plan_d_h_id = t_period_plan_s.t_period_plan_s_h_id
				   and t_period_plan_d.t_period_plan_d_katadan_size = t_period_plan_s.t_period_plan_s_katadan_size

			inner join m_product
					on t_period_plan_d.t_period_plan_d_product_id = m_product.m_product_id

						". $where_str. "
				 group by
					   t_period_plan_h.t_period_plan_h_id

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

		//目標生産予定日ごとに集計した際の注文番号を取得
		//集計の際に取ろうとすると、目標生産予定日は同じだが注文番号の違う
		//同一商品が存在した際に集計がおかしくなるためここで取得する
		$rows = array();
		if (strlen($ids)) {
			$q = "
					select
						   t_period_plan_h.t_period_plan_h_id
						  ,t_order_d.t_order_d_h_id

					  from t_period_plan_h
				inner join t_period_plan_d
						on t_period_plan_h.t_period_plan_h_id = t_period_plan_d.t_period_plan_d_h_id

				inner join t_order_d
						on t_period_plan_d.t_period_plan_d_order_d_id = t_order_d.t_order_d_id

					 where t_period_plan_h.t_period_plan_h_id in (". $ids. ")

					 group by
						   t_period_plan_h.t_period_plan_h_id
						  ,t_order_d.t_order_d_h_id";
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}
		$this->order_ids = $rows;

		//目標生産予定日ごとに集計した際の週間作業計画を取得
		//データが作成されたかどうかの目印になる
		$rows = array();
		if (strlen($ids)) {
			$q = "
					select
						   t_weekly_work_plan_h.t_weekly_work_plan_h_id
						  ,t_weekly_work_plan_o.t_weekly_work_plan_o_period_plan_h_id

					  from t_weekly_work_plan_h
				inner join t_weekly_work_plan_o
						on t_weekly_work_plan_h.t_weekly_work_plan_h_id = t_weekly_work_plan_o.t_weekly_work_plan_o_h_id


					 where t_weekly_work_plan_h.t_weekly_work_plan_h_status = 1
					   and t_weekly_work_plan_o.t_weekly_work_plan_o_period_plan_h_id in (". $ids. ")";
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}
		$this->period_plan_ids = $rows;

		//idを元に必要なデータを取得
		$rows = array();
		if (strlen($ids)) {
			$q = "
					select
							 t_period_plan_h.t_period_plan_h_id
							,t_period_plan_h.t_period_plan_h_seisan_shuryo_date
							,t_period_plan_h.t_period_plan_h_d_cnt
							,t_period_plan_h.t_period_plan_h_weekly_work_plan_id
							,t_period_plan_h.t_period_plan_h_note

							,t_period_plan_d.t_period_plan_d_h_id
							,t_period_plan_d.t_period_plan_d_product_id
							,t_period_plan_d.t_period_plan_d_katadan_size

							,t_period_plan_s.t_period_plan_s_katadan_size
							,t_period_plan_s.t_period_plan_s_block_su
							,t_period_plan_s.t_period_plan_s_core_su
							,t_period_plan_s.t_period_plan_s_katadan_su
							,t_period_plan_s.t_period_plan_s_d_cnt

							,m_product.m_product_nm
							,m_product.m_product_abbreviation

							,sum(t_period_plan_d.t_period_plan_d_ps) t_period_plan_d_ps
							,sum(t_period_plan_d.t_period_plan_d_cs) t_period_plan_d_cs

					  from t_period_plan_h
				inner join t_period_plan_d
						on t_period_plan_h.t_period_plan_h_id = t_period_plan_d.t_period_plan_d_h_id

				 left join t_period_plan_s
						on t_period_plan_d.t_period_plan_d_h_id = t_period_plan_s.t_period_plan_s_h_id
					   and t_period_plan_d.t_period_plan_d_katadan_size = t_period_plan_s.t_period_plan_s_katadan_size

				inner join m_product
						on t_period_plan_d.t_period_plan_d_product_id = m_product.m_product_id

					 where t_period_plan_h.t_period_plan_h_id in (". $ids. ")

				  group by
							 t_period_plan_h.t_period_plan_h_id
							,t_period_plan_h.t_period_plan_h_seisan_shuryo_date
							,t_period_plan_h.t_period_plan_h_d_cnt
							,t_period_plan_h.t_period_plan_h_weekly_work_plan_id
							,t_period_plan_h.t_period_plan_h_note

							,t_period_plan_d.t_period_plan_d_h_id
							,t_period_plan_d.t_period_plan_d_product_id
							,t_period_plan_d.t_period_plan_d_katadan_size

							,t_period_plan_s.t_period_plan_s_katadan_size
							,t_period_plan_s.t_period_plan_s_block_su
							,t_period_plan_s.t_period_plan_s_core_su
							,t_period_plan_s.t_period_plan_s_katadan_su
							,t_period_plan_s.t_period_plan_s_d_cnt

							,m_product.m_product_nm
							,m_product.m_product_abbreviation

					 order by
							". $c["order"];
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}
		}

		return $rows;
	}

	function insert($o)
	{
		$q = "
				select
						*
				  from t_order_h a
			inner join t_order_d b
					on a.t_order_h_id = b.t_order_d_h_id

			inner join m_product c
					on b.t_order_d_product_id = c.m_product_id

			 left join m_product_standard d
					on c.m_product_product_standard_id = d.m_product_standard_id

				 where a.t_order_h_status = 1		-- 有効な受注データ
				   and a.t_order_h_kbn = 1			-- メーカー受注
				   and b.t_order_d_seisan_shuryo_date >= '". $o->t_period_plan_h_seisan_shuryo_date_from. "'
				   and b.t_order_d_seisan_shuryo_date <= '". $o->t_period_plan_h_seisan_shuryo_date_to. "'

			  order by b.t_order_d_seisan_shuryo_date";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//目標生産予定日をどこかの日付に寄せるなどして変更があった場合、残骸のデータが残る為その期間のデータを無効にする
		$q = "
				update
					   t_period_plan_h
				   set t_period_plan_h_status = 0
				 where t_period_plan_h_seisan_shuryo_date >= '". $o->t_period_plan_h_seisan_shuryo_date_from. "'
				   and t_period_plan_h_seisan_shuryo_date <= '". $o->t_period_plan_h_seisan_shuryo_date_to. "'
				   and t_period_plan_h_status = 1";
		$this->db->exec($q);

		$_shuryo_date = "";
		$t_period_plan_h_id = 0;
		foreach ($rows as $k => $v) {
			//初回と日付が変わった場合のみ
			if ($_shuryo_date != $v->t_order_d_seisan_shuryo_date) {
				//初回以外は明細の登録が終わっているので明細数を設定する
				if (strlen($_shuryo_date)) {
					//いろいろなサマリーを登録
					$this->set_summary($t_period_plan_h_id);
				}

//				//現在のヘッダーデータを無効にする。
//				$q = "
//						update
//							   t_period_plan_h
//						   set t_period_plan_h_status = 0
//						 where t_period_plan_h_seisan_shuryo_date = '". $v->t_order_d_seisan_shuryo_date. "'
//						   and t_period_plan_h_status = 1";
//				$this->db->exec($q);

				//有効なヘッダーデータを登録
				$columns = array();
				$columns["t_period_plan_h_seisan_shuryo_date"] = "'". addslashes($v->t_order_d_seisan_shuryo_date). "'";
				$columns["t_period_plan_h_status"] = 1;
				$columns["t_period_plan_h_ruser"] = "'". addslashes($o->t_period_plan_h_ruser). "'";
				$columns["t_period_plan_h_uuser"] = "'". addslashes($o->t_period_plan_h_uuser). "'";
				$columns["t_period_plan_h_rdatetime"] = "now()";
				$columns["t_period_plan_h_udatetime"] = "now()";

				$q = "
						insert into t_period_plan_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
				$this->db->exec($q);

				//ヘッダーidを取得
				$t_period_plan_h_id = $this->db->lastInsertId();

				//いろいろ初期化
				$_shuryo_date = $v->t_order_d_seisan_shuryo_date;
			}

			//ここはみんな通る
			$columns = array();
			$columns["t_period_plan_d_h_id"] = "'". addslashes($t_period_plan_h_id). "'";
			$columns["t_period_plan_d_order_d_id"] = "'". addslashes($v->t_order_d_id). "'";
			$columns["t_period_plan_d_product_id"] = "'". addslashes($v->t_order_d_product_id). "'";
			$columns["t_period_plan_d_ps"] = "'". addslashes($v->t_order_d_ps). "'";
			$columns["t_period_plan_d_cs"] = "'". addslashes($v->t_order_d_cs). "'";

			$katadan_su = cp::katadan_maisu($v->t_order_d_ps, $v->m_product_cut_su, $v->m_product_core_su, $v->m_product_standard_sekiso_su);
			$sekiso_block_su = cp::sekiso_block_su($katadan_su, $v->m_product_standard_sekiso_su);
			$core_su = cp::cut_core_su($v->t_order_d_ps, $v->m_product_core_su);
			$columns["t_period_plan_d_katadan_size"] = "'". addslashes($v->m_product_standard_katadan_kikaku. $v->m_product_standard_katadan_size). "'";
			$columns["t_period_plan_d_katadan_su"] = "'". addslashes($katadan_su). "'";
			$columns["t_period_plan_d_block_su"] = "'". addslashes($sekiso_block_su). "'";
			$columns["t_period_plan_d_core_su"] = "'". addslashes($core_su). "'";

			$q = "
					insert into t_period_plan_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);

			$_shuryo_date = $v->t_order_d_seisan_shuryo_date;
		}

		//ループが終わった際、最終データを処理する
		//いろいろなサマリーを登録
		$this->set_summary($t_period_plan_h_id);
	}

	//いろいろなサマリーを登録
	function set_summary($h_id)
	{
		//明細数を登録
		//同一商品が複数ある場合もあるので合算したものを入れる
		$q = "
				update
					   t_period_plan_h
				   set t_period_plan_h_d_cnt = (
												select
													   count(a.cnt) cnt

												  from (
														select
															   count(t_period_plan_d_h_id) cnt
														  from t_period_plan_d
														 where t_period_plan_d_h_id = ". $h_id. "
													  group by t_period_plan_d_product_id
														) a
												)

				 where t_period_plan_h_id = ". $h_id;
		$this->db->exec($q);

		//目標生産予定日毎、片段サイズ毎のサマリーを登録
		//同一商品が複数ある場合もあるので合算したものを入れる
		$q = "
				insert into t_period_plan_s

					select
						   null
						  ,a.t_period_plan_d_h_id
						  ,a.t_period_plan_d_katadan_size
						  ,count(a.t_period_plan_d_h_id)
						  ,sum(a.t_period_plan_d_core_su)
						  ,sum(a.t_period_plan_d_block_su)
						  ,sum(a.t_period_plan_d_katadan_su)

					  from (
							select
								   t_period_plan_d_h_id
								  ,t_period_plan_d_katadan_size
								  ,t_period_plan_d_product_id
								  ,sum(t_period_plan_d_core_su) t_period_plan_d_core_su
								  ,sum(t_period_plan_d_block_su) t_period_plan_d_block_su
								  ,sum(t_period_plan_d_katadan_su) t_period_plan_d_katadan_su

							  from t_period_plan_d 
							 where t_period_plan_d_h_id = ". $h_id. "

						  group by t_period_plan_d_h_id
								  ,t_period_plan_d_katadan_size
								  ,t_period_plan_d_product_id
							) a
				  group by a.t_period_plan_d_h_id
						  ,a.t_period_plan_d_katadan_size";
		$this->db->exec($q);
	}

	function find_list_noki($ids)
	{
		$q = "
				select SQL_CALC_FOUND_ROWS
						*
				  from t_period_plan_h
			inner join t_period_plan_d
					on t_period_plan_h.t_period_plan_h_id = t_period_plan_d.t_period_plan_d_h_id

			inner join t_order_d
						on t_period_plan_d.t_period_plan_d_order_d_id = t_order_d.t_order_d_id

			inner join m_product
					on t_period_plan_d.t_period_plan_d_product_id = m_product.m_product_id

				 where t_period_plan_h.t_period_plan_h_id in (". $ids. ")

			  order by t_order_d.t_order_d_kibo_noki_date
			  		  ,t_period_plan_d.t_period_plan_d_katadan_size
			  		  ,t_order_d.t_order_d_product_id";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}

	function find_list_sagyo($ids)
	{
		//一気にやるのは無理なので一旦テンポラリーテーブルに入れて処理する
		$q = "
				create temporary table tmp_sagyo (
										 tmp_sagyo_id int(11) not null auto_increment
										,t_period_plan_h_id int(11) null default '0'
										,m_product_id int(11) null default '0' comment '商品id'
										,m_product_nm varchar(200) null default '' comment '商品名'
										,m_product_abbreviation varchar(200) null default '' comment '商品略称'
										,t_period_plan_d_ps int(11) null default '0' comment 'ps数'
										,t_period_plan_d_cs int(11) null default '0' comment 'cs数'
										,t_period_plan_d_katadan_size varchar(10) null default '' comment '片段サイズ'
										,m_product_standard_sekiso_su tinyint(4) null default '0' comment '積層数'
										,t_period_plan_d_katadan_su int(11) null default '0' comment '必要片段枚数'
										,t_period_plan_d_block_su int(11) null default '0' comment '必要ブロック数'
										,t_period_plan_d_core_su int(11) null default '0' comment '必要コア数'
										,primary key (tmp_sagyo_id))";
		$this->db->exec($q);

		//該当データをテンポラリーテーブルへ入れる
		$q = "
				insert into tmp_sagyo

					select
						   null
						  ,t_period_plan_h.t_period_plan_h_id
						  ,m_product.m_product_id
						  ,m_product.m_product_nm
						  ,m_product.m_product_abbreviation
						  ,t_period_plan_d.t_period_plan_d_ps
						  ,t_period_plan_d.t_period_plan_d_cs
						  ,t_period_plan_d.t_period_plan_d_katadan_size
						  ,m_product_standard.m_product_standard_sekiso_su
						  ,t_period_plan_d.t_period_plan_d_katadan_su
						  ,t_period_plan_d.t_period_plan_d_block_su
						  ,t_period_plan_d.t_period_plan_d_core_su

					  from t_period_plan_h
				inner join t_period_plan_d
						on t_period_plan_h.t_period_plan_h_id = t_period_plan_d.t_period_plan_d_h_id

				inner join t_order_d
							on t_period_plan_d.t_period_plan_d_order_d_id = t_order_d.t_order_d_id

				inner join m_product
						on t_period_plan_d.t_period_plan_d_product_id = m_product.m_product_id

				 left join m_product_standard
						on m_product.m_product_product_standard_id = m_product_standard.m_product_standard_id

					 where t_period_plan_h.t_period_plan_h_id in (". $ids. ")";
		$this->db->exec($q);

		//集計元データを取得
		$q = "
				select
					   a.m_product_nm
					  ,a.m_product_abbreviation
					  ,sum(a.t_period_plan_d_ps)t_period_plan_d_ps
					  ,sum(a.t_period_plan_d_cs) t_period_plan_d_cs
					  ,a.t_period_plan_d_katadan_size
					  ,a.m_product_standard_sekiso_su
					  ,sum(a.t_period_plan_d_katadan_su) t_period_plan_d_katadan_su
					  ,sum(a.t_period_plan_d_block_su) t_period_plan_d_block_su
					  ,sum(a.t_period_plan_d_core_su) t_period_plan_d_core_su
				  from tmp_sagyo a

			  group by
					   a.m_product_nm
					  ,a.m_product_abbreviation
					  ,a.t_period_plan_d_katadan_size
					  ,a.m_product_standard_sekiso_su

			  order by a.t_period_plan_d_katadan_size
				  	  ,a.m_product_standard_sekiso_su
					  ,a.m_product_id";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		return $rows;
	}

	function change_info($o)
	{
		$columns = array();
		$columns["t_period_plan_h_weekly_work_plan_id"] = "'". addslashes($o->t_period_plan_h_weekly_work_plan_id). "'";
		$columns["t_period_plan_h_note"] = "'". addslashes($o->t_period_plan_h_note). "'";

		$sets = array();
		foreach ($columns as $k => $v) {
			$sets[] = $k. " = ". $v;
		}

		$q = "
				update t_period_plan_h set ". implode(", ", $sets). " where t_period_plan_h_id = ". (int)$o->t_period_plan_h_id;
		$this->db->exec($q);
	}

	function create_verify($o)
	{
		if ($o->t_period_plan_h_seisan_shuryo_date_from == "") {
			$this->errors[] = "目標生産予定日(from)を入力してください。";
		}
		if ($o->t_period_plan_h_seisan_shuryo_date_to == "") {
			$this->errors[] = "目標生産予定日(to)を入力してください。";
		}
		return !$this->errors;
	}
}
