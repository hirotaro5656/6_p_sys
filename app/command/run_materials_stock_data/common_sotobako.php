<?php
//外箱の発注処理
//在庫の考え方として注文が入った分の外箱を最小ロット数分入荷する。
//注文分の外箱は在庫として計上せず、最小ロット - 外箱数 を在庫とする。
//例）30(現在在庫)、100(最小ロット)、80(必要cs数)
//						↓
//100(最小ロット) - 80(必要cs数) + 30(現在在庫) = 50(最終在庫数)

class common_sotobako
{
	var $ok_msg = array();
	var $err_msg = array();
	var $db;

	function __construct()
	{
		//DB接続
		$this->db = app::$db;
	}

	//今のところ通常の実行と登録時に通常実行から漏れた注文データが来る予定
	//run_kbnで判断(1：通常 2：漏れ)
	function run_sotobako($rows, $start_day, $end_day, $lead_time, $run_kbn)
	{
		//テンポラリーテーブルを作成
		$this->create_temporary_product_list_table();
		$this->create_temporary_use_stock_list_table();
		$this->create_temporary_use_stock_summary_table();
		$this->create_temporary_order_no_list();

		//該当商品の注文Noをテンポラリーテーブルへデータを入れる
		foreach ($rows as $k => $v) {
			$columns = array();
			$columns["tmp_order_no_list_h_id"] = "'". addslashes($v->t_order_h_id). "'";
			$columns["tmp_order_no_list_d_id"] = "'". addslashes($v->t_order_d_id). "'";
			$columns["tmp_order_no_list_product_id"] = "'". addslashes($v->t_order_d_product_id). "'";

			$q = "
					insert into tmp_order_no_list (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);
		}

		//該当商品をテンポラリーテーブルへデータを入れる
		foreach ($rows as $k => $v) {
			$columns = array();
			$columns["tmp_product_list_product_id"] = "'". addslashes($v->t_order_d_product_id). "'";
			$columns["tmp_product_list_ps"] = "'". addslashes($v->t_order_d_ps). "'";
			$columns["tmp_product_list_cs"] = "'". addslashes($v->t_order_d_cs). "'";

			$q = "
					insert into tmp_product_list (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);
		}

		$q = "
				select
					   *
				  from (
						-- 注文のあった商品のケース数のサマリを取得
						select
							   a.tmp_product_list_product_id
							  ,sum(a.tmp_product_list_cs) tmp_product_list_cs
							  ,sum(a.tmp_product_list_ps) tmp_product_list_ps
						  from tmp_product_list a
					  group by a.tmp_product_list_product_id
						) a

			inner join m_materials_product b
					on a.tmp_product_list_product_id = b.m_materials_product_product_id
				   -- 有効な商品
				   and b.m_materials_product_status = 1

			inner join m_materials_stock c
					on b.m_materials_product_stock_id = c.m_materials_stock_id
				   -- 有効な資材
				   and c.m_materials_stock_status = 1

				 -- 外箱を指定
 				 where c.m_materials_stock_type = 3";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//発注先・納品先ごとに注文書を作成する為、必要情報を持ったデータをテンポラリーテーブルへ
		foreach ($rows as $k => $v) {
			$columns = array();
			$columns["tmp_use_stock_list_cs"] = "'". addslashes($v->tmp_product_list_cs). "'";
			$columns["tmp_use_stock_list_ps"] = "'". addslashes($v->tmp_product_list_ps). "'";
			$columns["tmp_use_stock_list_stock_id"] = "'". addslashes($v->m_materials_product_stock_id). "'";
			$columns["tmp_use_stock_list_product_id"] = "'". addslashes($v->m_materials_product_product_id). "'";
			$columns["tmp_use_stock_list_used"] = "'". addslashes($v->m_materials_product_used). "'";
			$columns["tmp_use_stock_list_supplier_id"] = "'". addslashes($v->m_materials_stock_supplier_id). "'";
			$columns["tmp_use_stock_list_delivery_id"] = "'". addslashes($v->m_materials_stock_delivery_id). "'";
			$columns["tmp_use_stock_list_item_no"] = "'". addslashes($v->m_materials_stock_item_no). "'";
			$columns["tmp_use_stock_list_nm"] = "'". addslashes($v->m_materials_stock_nm). "'";
			$columns["tmp_use_stock_list_type"] = "'". addslashes($v->m_materials_stock_type). "'";
			$columns["tmp_use_stock_list_unit_price"] = "'". addslashes($v->m_materials_stock_unit_price). "'";
			$columns["tmp_use_stock_list_lead_time"] = "'". addslashes($v->m_materials_stock_lead_time). "'";
			$columns["tmp_use_stock_list_minimum_lot"] = "'". addslashes($v->m_materials_stock_minimum_lot). "'";
			$columns["tmp_use_stock_list_threshold"] = "'". addslashes($v->m_materials_stock_threshold). "'";
			$columns["tmp_use_stock_list_total_quantity"] = "'". addslashes($v->m_materials_stock_total_quantity). "'";
			$columns["tmp_use_stock_list_status"] = 1;

			$q = "
					insert into tmp_use_stock_list (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);
		}

		//発注先・納品先のデータを抽出
		$q = "
				select
					   a.tmp_use_stock_list_supplier_id
					  ,a.tmp_use_stock_list_delivery_id
				  from tmp_use_stock_list a
			  group by a.tmp_use_stock_list_supplier_id
					  ,a.tmp_use_stock_list_delivery_id";
		$_rows = array();
		if ($r = $this->db->query($q)) {
			$_rows = $r->fetchAll();
		}

		//PDFを作成する為の準備
		require_once(__DIR__. "/../../models/tcpdf/tcpdf.php");
		require_once(__DIR__. "/../../models/fpdi/autoload.php");
		$this->tmp_dn = cns_pdf_path. "/";

		//発注先・納品先ごとにPDFを作成
		$h_ids = array();
		$p_fn = array();
		$admin_fns = array();

		$add_msg = array();

		foreach ($_rows as $_k => $_v) {
			//サマリーテーブルを初期化
			$this->db->exec("truncate table tmp_use_stock_summary");

			//該当データを取得してサマリーテーブルへ入れる
			$q = "
					insert into tmp_use_stock_summary

							select
								   null
								  ,sum(a.tmp_use_stock_list_cs) tmp_use_stock_list_cs
								  ,sum(a.tmp_use_stock_list_ps) tmp_use_stock_list_ps
								  ,0
								  ,a.tmp_use_stock_list_stock_id
								  ,a.tmp_use_stock_list_supplier_id
								  ,a.tmp_use_stock_list_delivery_id
								  ,a.tmp_use_stock_list_item_no
								  ,a.tmp_use_stock_list_nm
								  ,a.tmp_use_stock_list_unit_price
								  ,a.tmp_use_stock_list_lead_time
								  ,a.tmp_use_stock_list_minimum_lot
								  ,a.tmp_use_stock_list_threshold
								  ,a.tmp_use_stock_list_total_quantity
								  ,b.m_materials_supplier_nm
								  ,b.m_materials_supplier_labels
								  ,b.m_materials_supplier_mail
								  ,b.m_materials_supplier_tel
								  ,b.m_materials_supplier_fax
								  ,c.m_materials_delivery_info
								  ,0

							  from tmp_use_stock_list a
						inner join m_materials_supplier b
								on a.tmp_use_stock_list_supplier_id = b.m_materials_supplier_id

						inner join m_materials_delivery c
								on a.tmp_use_stock_list_delivery_id = c.m_materials_delivery_id

							 where a.tmp_use_stock_list_supplier_id = ". $_v->tmp_use_stock_list_supplier_id. "
							   and a.tmp_use_stock_list_delivery_id = ". $_v->tmp_use_stock_list_delivery_id. "
							   and a.tmp_use_stock_list_status = 1

						  group by
								   a.tmp_use_stock_list_stock_id
								  ,a.tmp_use_stock_list_supplier_id
								  ,a.tmp_use_stock_list_delivery_id
								  ,a.tmp_use_stock_list_item_no
								  ,a.tmp_use_stock_list_nm
								  ,a.tmp_use_stock_list_unit_price
								  ,a.tmp_use_stock_list_lead_time
								  ,a.tmp_use_stock_list_minimum_lot
								  ,a.tmp_use_stock_list_threshold
								  ,a.tmp_use_stock_list_total_quantity
								  ,b.m_materials_supplier_nm
								  ,b.m_materials_supplier_labels
								  ,b.m_materials_supplier_mail
								  ,b.m_materials_supplier_tel
								  ,b.m_materials_supplier_fax
								  ,c.m_materials_delivery_info";
			$this->db->exec($q);

			//通常とは違うデータを出力する場合があるので、あらかじめ用意しておく
			$this->change_disp_quantity();

			//表示対象のデータのみ出力
			$q = "
					select
						   *
					  from tmp_use_stock_summary

-- 	 where tmp_use_stock_summary_status = 1 しばらくデバッグ用に表示";
			$rows = array();
			if ($r = $this->db->query($q)) {
				$rows = $r->fetchAll();
			}

			//対象データが存在時にPDFを作成する
			$h_id = 0;
			if (count($rows)) {
				//資材在庫履歴を追加
				$h_id = $this->material_order_history($rows, $start_day, $end_day);

				//PDF作成
				$_p_fn = $this->create_pdf($rows, $h_id, $start_day, $end_day, $lead_time, $run_kbn);
				$p_fn[$_v->tmp_use_stock_list_supplier_id][] = $_p_fn;

				//CSV作成
				$_c_fn = $this->create_csv($rows, $h_id, $start_day, $end_day, $lead_time);

				//管理者送信ファイル準備
				$admin_fns[] = $_p_fn;
				$admin_fns[] = $_c_fn;

				//資材在庫変更履歴
				$this->materials_stock_history($rows);

				$h_ids[] = $h_id;

				//外箱の注文情報を設定
				$add_msg[$_v->tmp_use_stock_list_supplier_id][$_v->tmp_use_stock_list_delivery_id] = $this->add_note($h_id, $_v->tmp_use_stock_list_supplier_id, $_v->tmp_use_stock_list_delivery_id);
			} else {
				//データがない場合は何もしない
				continue;
			}
		}

		//資材発注先情報を取得してメール送信
		foreach ($p_fn as $k => $v) {
			$q = "
					select
						   *
					  from m_materials_supplier
					 where m_materials_supplier_id = ". $k;
			$s = $this->db->query($q);
			$o = $s->fetch();
			if ($o === false) {
				$o = new stdClass();
			}

			//発注先ごとにメール送信
			if (cns_system_setting == "release") {
				//本番環境のみ送信
				$this->order_mail($o->m_materials_supplier_mail, $v, $k, $add_msg, $run_kbn);
			}
		}

		//メール送信後、送信済みフラグを立てる
		foreach ($h_ids as $k => $v) {
			$q = "
				update t_material_order_history_h
				   set t_material_order_history_h_send_flg = 1
				 where t_material_order_history_h_id = ". $v;
			$this->db->exec($q);
		}

		//自分用に何かのメール送信
		if (cns_system_setting == "release") {
			//本番環境のみ送信
			cp::admin_mail("【外箱発注通知】", "", $admin_fns);
		}
	}

	function create_temporary_product_list_table()
	{
		$q = "
				create temporary table if not exists tmp_product_list (
					tmp_product_list_id int(11) unsigned not null auto_increment,
					tmp_product_list_product_id int(11) unsigned not null default '0' comment '商品id',
					tmp_product_list_ps int(11) unsigned not null default '0' comment 'ps数',
					tmp_product_list_cs int(11) unsigned not null default '0' comment 'cs数',
					primary key (tmp_product_list_id) using btree
				)
				collate='utf8mb4_general_ci'
				engine=innodb";
		$this->db->exec($q);

		//使いまわしの可能性がある為念のためデータ削除
		$this->db->exec("truncate table tmp_product_list");
	}

	function create_temporary_use_stock_list_table()
	{
		$q = "
				create temporary table if not exists tmp_use_stock_list (
					tmp_use_stock_list_id int(10) unsigned not null auto_increment,
					tmp_use_stock_list_cs int(10) unsigned null default '0' comment '使用cs数',
					tmp_use_stock_list_ps int(10) unsigned null default '0' comment '使用ps数',
					tmp_use_stock_list_stock_id int(10) unsigned null default '0' comment '資材id',
					tmp_use_stock_list_product_id int(10) unsigned null default '0' comment '商品id',
					tmp_use_stock_list_used tinyint(3) unsigned null default '0' comment '使用数',
					tmp_use_stock_list_supplier_id int(10) unsigned null default '0' comment '発注先id',
					tmp_use_stock_list_delivery_id int(10) unsigned null default '0' comment '納入先id',
					tmp_use_stock_list_item_no varchar(255) null default '' comment '資材no' collate 'utf8mb4_general_ci',
					tmp_use_stock_list_nm varchar(255) null default '' comment '資材名' collate 'utf8mb4_general_ci',
					tmp_use_stock_list_type tinyint(3) unsigned null default '0' comment '資材タイプ',
					tmp_use_stock_list_unit_price decimal(7,2) unsigned null default '0.00' comment '単価',
					tmp_use_stock_list_lead_time tinyint(3) unsigned null default '0' comment 'リードタイム',
					tmp_use_stock_list_minimum_lot int(10) unsigned null default '0' comment '最低ロット数',
					tmp_use_stock_list_threshold smallint(5) unsigned null default '0' comment '閾値',
					tmp_use_stock_list_total_quantity int(10) unsigned null default '0' comment '総在庫数',
					tmp_use_stock_list_status tinyint(3) unsigned null default '0' comment '0：無効 1：有効',
					primary key (tmp_use_stock_list_id) using btree,
					index idx_tmp_use_stock_list_01 (tmp_use_stock_list_supplier_id, tmp_use_stock_list_delivery_id) using btree,
					index idx_tmp_use_stock_list_02 (tmp_use_stock_list_stock_id) using btree
				)
				collate='utf8mb4_general_ci'
				engine=innodb";
		$this->db->exec($q);

		//使いまわしの可能性がある為念のためデータ削除
		$this->db->exec("truncate table tmp_use_stock_list");
	}

	function create_temporary_use_stock_summary_table()
	{
		$q = "
				create temporary table if not exists tmp_use_stock_summary (
					tmp_use_stock_summary_id int(10) unsigned not null auto_increment,
					tmp_use_stock_summary_cs int(10) unsigned null default '0' comment '合計cs数',
					tmp_use_stock_summary_ps int(10) unsigned null default '0' comment '合計ps数',
					tmp_use_stock_summary_disp_quantity int(10) unsigned null default '0' comment '合計表示用数量',
					tmp_use_stock_summary_stock_id int(10) unsigned null default '0' comment '資材id',
					tmp_use_stock_summary_supplier_id int(10) unsigned null default '0' comment '発注先id',
					tmp_use_stock_summary_delivery_id int(10) unsigned null default '0' comment '納入先id',
					tmp_use_stock_summary_item_no varchar(255) null default '' comment '資材no' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_nm varchar(255) null default '' comment '資材名' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_unit_price decimal(7,2) unsigned null default '0.00' comment '単価',
					tmp_use_stock_summary_lead_time tinyint(3) unsigned null default '0' comment 'リードタイム',
					tmp_use_stock_summary_minimum_lot int(10) unsigned null default '0' comment '最低ロット数',
					tmp_use_stock_summary_threshold smallint(5) unsigned null default '0' comment '閾値',
					tmp_use_stock_summary_total_quantity int(10) unsigned null default '0' comment '総在庫数',
					tmp_use_stock_summary_supplier_nm varchar(255) null default '' comment '発注先名' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_supplier_labels varchar(255) null default '' comment '発注書宛名' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_supplier_mail varchar(255) null default '' comment '発注先メールアドレス' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_supplier_tel varchar(20) null default '' comment '発注先tel' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_supplier_fax varchar(20) null default '' comment '発注先fax' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_delivery_info text null default null comment '納品先情報' collate 'utf8mb4_general_ci',
					tmp_use_stock_summary_status tinyint(3) unsigned null default '0' comment '0：無効 1：有効',
					primary key (tmp_use_stock_summary_id) using btree,
					index idx_tmp_use_stock_summary_01 (tmp_use_stock_summary_supplier_id, tmp_use_stock_summary_delivery_id) using btree,
					index idx_tmp_use_stock_summary_02 (tmp_use_stock_summary_stock_id) using btree
				)
				collate='utf8mb4_general_ci'
				engine=innodb";
		$this->db->exec($q);

		//使いまわしの可能性がある為念のためデータ削除
		$this->db->exec("truncate table tmp_use_stock_summary");
	}

	function create_temporary_order_no_list()
	{
		$q = "
				create temporary table if not exists tmp_order_no_list (
					tmp_order_no_list_id int(11) not null auto_increment,
					tmp_order_no_list_h_id int(11) null default '0' comment '受注id',
					tmp_order_no_list_d_id bigint(20) null default '0' comment '受注明細id',
					tmp_order_no_list_product_id bigint(20) null default '0' comment '商品id',
					tmp_order_no_list_note text null default null comment 'メモ' collate 'utf8mb4_general_ci',
					primary key (tmp_order_no_list_id) using btree,
					index idx_tmp_order_no_list_01 (tmp_order_no_list_d_id) using btree,
					index idx_tmp_order_no_list_02 (tmp_order_no_list_product_id) using btree
				)
				collate='utf8mb4_general_ci'
				engine=innodb";
		$this->db->exec($q);

		//使いまわしの可能性がある為念のためデータ削除
		$this->db->exec("truncate table tmp_order_no_list");
	}

	function add_note($h_id, $supplier_id, $delivery_id)
	{
		//発注情報を取得
		$q = "
				select
					   *
				  from t_material_order_history_h
				 where t_material_order_history_h_id = ". (int)$h_id;
		$s = $this->db->query($q);
		$o = $s->fetch();

		//どのような注文をしたのかを取得
		$q = "
				select
					   a.tmp_order_no_list_h_id
					  ,a.tmp_order_no_list_d_id
					  ,a.tmp_order_no_list_product_id
					  ,c.tmp_use_stock_summary_status
					  ,c.tmp_use_stock_summary_total_quantity
					  ,c.tmp_use_stock_summary_disp_quantity
					  ,c.tmp_use_stock_summary_cs
					  ,d.m_materials_stock_total_quantity
					  ,concat(c.tmp_use_stock_summary_item_no, '：', c.tmp_use_stock_summary_nm) item_nm

				  from tmp_order_no_list a
			inner join m_materials_product b
					on a.tmp_order_no_list_product_id = b.m_materials_product_product_id

			inner join tmp_use_stock_summary c
					on b.m_materials_product_stock_id = c.tmp_use_stock_summary_stock_id

			inner join m_materials_stock d
					on b.m_materials_product_stock_id = d.m_materials_stock_id
			
				 where tmp_use_stock_summary_supplier_id = ". $supplier_id. "
				   and tmp_use_stock_summary_delivery_id = ". $delivery_id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		//今後何か追記していくかもしれない為、一括でやらない
		foreach ($rows as $k => $v) {
			$_s = "(未発注)";
			if ($v->tmp_use_stock_summary_status) {
				$_s = "【発注済】";
			}

			//処理の履歴をメモへ
			$s = $_s. "\n"
			   . "必要数：". $v->tmp_use_stock_summary_cs. "\n"
			   . "処理前在庫数：". $v->tmp_use_stock_summary_total_quantity. "\n"
			   . "処理後在庫数：". $v->m_materials_stock_total_quantity. "\n"
			   . "注文数：". $v->tmp_use_stock_summary_disp_quantity. "\n"
			   . "注文番号：". $h_id. "\n"
			   . "資材名：". $v->item_nm. "\n"
			   . $o->t_material_order_history_h_start_day. "～". $o->t_material_order_history_h_end_day. "分\n"
			   . "----------". date("Y-m-d H:i:s"). "----------\n\n";

			//一旦テンポラリテーブルへ書き込む
			$q = "
				  update tmp_order_no_list
					 set tmp_order_no_list_note = '". $s. "'
				   where tmp_order_no_list_d_id = ". $v->tmp_order_no_list_d_id. "
					 and tmp_order_no_list_product_id = ". $v->tmp_order_no_list_product_id;
			$this->db->exec($q);
		}

		//受注明細に外箱の処理状況を書き込む
		$q = "
				select
					   *
				  from tmp_order_no_list a
			inner join t_order_d b
					on a.tmp_order_no_list_d_id = b.t_order_d_id

			inner join m_materials_product c
					on b.t_order_d_product_id = c.m_materials_product_product_id

			inner join m_materials_stock d
					on c.m_materials_product_stock_id = d.m_materials_stock_id

				 where d.m_materials_stock_type = 3
				   and d.m_materials_stock_supplier_id = ". $supplier_id. "
				   and d.m_materials_stock_delivery_id = ". $delivery_id;
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		$s = array();
		foreach ($rows as $k => $v) {
			$q = "
				  update t_order_d
					 set t_order_d_sotobako_flg = '1'
						,t_order_d_sotobako_note = concat('". $v->tmp_order_no_list_note. "', ifnull(t_order_d_sotobako_note, ''))
				   where t_order_d_id = ". $v->tmp_order_no_list_d_id;
			$this->db->exec($q);

			//ついでに配送先毎メールに記載用のデータを取得(発注したかどうかを知りたい)
			$q = "
					select
						   *
					  from tmp_use_stock_summary a
					 where a.tmp_use_stock_summary_stock_id = ". $v->m_materials_product_stock_id;
			$_s = $this->db->query($q);
			$_o = $_s->fetch();

			//内容を生成する
			$_s = "        ";
			if ($_o->tmp_use_stock_summary_status) {
				$_s = "【発注】";
			}
			$s[] = $_s. " ". $v->t_order_d_kibo_noki_date. "  ". $v->m_materials_stock_item_no. "：". $v->m_materials_stock_nm;
		}

		return implode("\n", $s);
	}

	function create_pdf($_rows, $h_id, $start_day, $end_day, $lead_time, $run_kbn)
	{
		//http://www.t-net.ne.jp/~cyfis/tcpdf/index.html
		$pdf = new setasign\Fpdi\Tcpdf\Fpdi();

		$pdf->SetMargins(0, 0, 0);			//マージン無効
		$pdf->SetAutoPageBreak(false);		//自動改ページ無効
		$pdf->setPrintHeader(false);		//ヘッダー無効
		$pdf->setPrintFooter(false);		//フッター無効

		//共有の注文書を指定
		$pdf->setSourceFile(__DIR__. "/../../view/pdf/purchase_order_sotobako.pdf");

		//一覧に出力できる明細数
		$list_max_cnt = 20;

		//明細数
		$list_cnt = count($_rows);

		//ヘッダー・フッター系情報
		$supplier_id = $_rows[0]->tmp_use_stock_summary_supplier_id;
		$delivery_id = $_rows[0]->tmp_use_stock_summary_delivery_id;
		$supplier_labels = $_rows[0]->tmp_use_stock_summary_supplier_labels;
		$delivery_info = $_rows[0]->tmp_use_stock_summary_delivery_info;
		$order_no = $h_id;

		//何ページ必要か
		$page_cnt = ceil(($list_cnt / $list_max_cnt));

		for ($i = 0; $i < $page_cnt; $i++) {
			//テンプレートページ追加
			$pdf->AddPage();
			$page = $pdf->importPage(1);
			$pdf->useTemplate($page);

			//小計
			$_shokei = 0;

			//注文日
			$pdf->SetFont("ipam", "", 8);
			$pdf->Text(153, 38, date("Y年m月d日"));
			$pdf->Text(153, 41.5, $h_id);

			//宛先
			$pdf->SetFont("ipam", "", 14);
			$pdf->Text(22, 45, $supplier_labels);

			//会社名
			$pdf->SetFont("ipam", "", 9);
			$pdf->Text(136, 50, "株式会社 パーチ 大野工場");
			$pdf->Text(136, 55, "〒501-0504");
			$pdf->Text(136, 60, "岐阜県揖斐郡大野町野2443-1");

			$pdf->SetFont("ipam", "", 8);
			$pdf->Text(156, 65, "TEL ：0585-34-1856");
			$pdf->Text(156, 69, "FAX ：0585-34-1854");
			$pdf->Text(156, 73, "担当：上杉");

			//ここから明細出力
			for ($j = 0; $j < $list_max_cnt; $j++) {
				$_cnt = (($list_max_cnt * $i) + $j);

				//データ終了の場合は処理を抜ける
				if (!$_rows[$_cnt]->tmp_use_stock_summary_stock_id) {
					break;
				}

				//品番・品名
				$pdf->SetFont("ipam", "", 10);
				$_item_no = cp::pdf_lpad($_rows[$_cnt]->tmp_use_stock_summary_item_no, 4);
				$pdf->Text(21, (($j * 7.45) + 87.5), $_item_no. "：". $_rows[$_cnt]->tmp_use_stock_summary_nm);

				//在庫数
				$_total_quantity = cp::pdf_lpad(number_format($_rows[$_cnt]->tmp_use_stock_summary_total_quantity), 11);
				$pdf->Text(95, (($j * 7.45) + 87.5), $_total_quantity);

				//数量
				$_disp_quantity = cp::pdf_lpad(number_format($_rows[$_cnt]->tmp_use_stock_summary_disp_quantity), 11);
				$pdf->Text(113, (($j * 7.45) + 87.5), $_disp_quantity);

				//差分
				$_sabun = cp::pdf_lpad(number_format((int)($_rows[$_cnt]->tmp_use_stock_summary_total_quantity) - (int)($_rows[$_cnt]->tmp_use_stock_summary_disp_quantity)), 11);
				$pdf->Text(127, (($j * 7.45) + 87.5), $_sabun);

				//単価
				$_unit_price = cp::pdf_lpad(number_format($_rows[$_cnt]->tmp_use_stock_summary_unit_price, 2), 11);
				$pdf->Text(148, (($j * 7.45) + 87.5), $_unit_price);

				//金額
				$_kei = floor($_rows[$_cnt]->tmp_use_stock_summary_disp_quantity * $_rows[$_cnt]->tmp_use_stock_summary_unit_price);
				$_total = cp::pdf_lpad(number_format($_kei), 11);
				$pdf->Text(168, (($j * 7.45) + 87.5), $_total);

//しばらくデバッグ用に表示
$pdf->Text(189, (($j * 7.45) + 87.5), $_rows[$_cnt]->tmp_use_stock_summary_status. "(". $_rows[$_cnt]->tmp_use_stock_summary_cs. "cs)");

				//小計を保持
				$_shokei = $_shokei + $_kei;
			}

			//小計
			$pdf->SetFont("ipam", "", 12);
			$shokei = cp::pdf_lpad(number_format($_shokei), 15);
			$pdf->Text(156, 236.5, $shokei);

			//合計
			$pdf->SetFont("ipam", "", 16);
			$pdf->Text(53, 70, $shokei. "円");

			//納品先
			$pdf->SetFont("ipam", "", 14);
			$pdf->Text(21, 258, "納品場所：". $delivery_info);

			//納品日
			switch ($run_kbn) {
				case 2:
					$pdf->Text(21, 264, "納品日　：できる限り早目での納品をお願いします。");
					break;

				default:
					$pdf->Text(21, 264, "納品日　：". date("Y年m月d日", strtotime(date("Y-m-d"). "+". $lead_time. " day")). "（". date("Y年m月d日", strtotime($start_day)). "～". date("Y年m月d日", strtotime($end_day)). "注文分）");
			}
		}

		//ファイル出力
		$fn = $this->tmp_dn. $h_id. "_". $supplier_id. "_". $delivery_id. ".pdf";
		$pdf->Output($fn, "F");

//		ob_end_clean();

		return $fn;
	}

	function create_csv($_rows, $h_id, $start_day, $end_day, $lead_time)
	{
		$supplier_id = $_rows[0]->tmp_use_stock_summary_supplier_id;
		$delivery_id = $_rows[0]->tmp_use_stock_summary_delivery_id;
		$supplier_nm = $_rows[0]->tmp_use_stock_summary_supplier_nm;

		$fn = $this->tmp_dn. $h_id. "_". $supplier_id. "_". $delivery_id. ".csv";

		//1行目出力
		$title = array();
		$title[] = "商品納品日";
		$title[] = "";
		$s = '"'. implode('","', $title). '"'. "\r\n";
		common::put_file($fn, $s);

		$_line = array();
		$_line[] = date("Y年m月d日", strtotime($start_day)). "～". date("Y年m月d日", strtotime($end_day));
		$_line[] = "";
		$s = '"'. implode('","', $_line). '"'. "\r\n";
		common::put_file($fn, $s);

		//2行目出力
		$_sp = array();
		$_sp[] = "";
		$_sp[] = "";
		$s = '"'. implode('","', $_sp). '"'. "\r\n";
		common::put_file($fn, $s);

		//3行目出力
		$title = array();
		$title[] = "発注先";
		$title[] = "外箱納品日";
		$s = '"'. implode('","', $title). '"'. "\r\n";
		common::put_file($fn, $s);

		$_line = array();
		$_line[] = $supplier_nm;
		$_line[] = date("Y年m月d日", strtotime(date("Y-m-d"). "+". $lead_time. " day"));
		$s = '"'. implode('","', $_line). '"'. "\r\n";
		common::put_file($fn, $s);

		//4行目出力
		$_sp = array();
		$_sp[] = "";
		$_sp[] = "";
		$s = '"'. implode('","', $_sp). '"'. "\r\n";
		common::put_file($fn, $s);

		//5行目出力
		$title = array();
		$title[] = "品名";
		$title[] = "数量";
		$s = '"'. implode('","', $title). '"'. "\r\n";
		common::put_file($fn, $s);

		//明細出力
		foreach ($_rows as $k => $v) {
			$_line = array();
			$_line[] = $v->tmp_use_stock_summary_nm;
			$_line[] = $v->tmp_use_stock_summary_disp_quantity;
			$s = '"'. implode('","', $_line). '"'. "\r\n";
			common::put_file($fn, $s);
		}

		return $fn;
	}

	//資材の在庫数と履歴を追記
	function materials_stock_history($_rows)
	{
		foreach ($_rows as $k => $v) {
			//資材発注対象のみ履歴と在庫数を更新
			if ($v->tmp_use_stock_summary_status) {
				cp::register_materials_stock_history($v->tmp_use_stock_summary_stock_id, constant::$stock_kbn["nyuka"], $v->tmp_use_stock_summary_disp_quantity, "");
			}

			//外箱の在庫数は消耗品扱いとし、入ってすぐに使用したものとする
			//総在庫数を変更
			$_quantity = $v->tmp_use_stock_summary_cs;

			//ここからが特別処理-------------------------------------------------------------
			//ネコハウス家型【111】は外箱だが内箱っぽいので入り数分必要
			if ($v->tmp_use_stock_summary_stock_id == 111) {
				$_quantity = $v->tmp_use_stock_summary_ps;
			}
			//ここまでが特別処理-------------------------------------------------------------

			$q = "
				update m_materials_stock
				   set m_materials_stock_total_quantity = m_materials_stock_total_quantity - ". $_quantity. "
				 where m_materials_stock_id = ". $v->tmp_use_stock_summary_stock_id;
			$this->db->exec($q);
		}
	}

	//資材発注履歴
	function material_order_history($_rows, $start_day, $end_day)
	{
		$columns = array();
		$columns["t_material_order_history_h_supplier_id"] = "'". addslashes($_rows[0]->tmp_use_stock_summary_supplier_id). "'";
		$columns["t_material_order_history_h_delivery_id"] = "'". addslashes($_rows[0]->tmp_use_stock_summary_delivery_id). "'";
		$columns["t_material_order_history_h_type"] = 3;
		$columns["t_material_order_history_h_start_day"] = "'". addslashes($start_day). "'";
		$columns["t_material_order_history_h_end_day"] = "'". addslashes($end_day). "'";
		$columns["t_material_order_history_h_send_flg"] = 0;
		$columns["t_material_order_history_h_exec_flg"] = 0;
		$columns["t_material_order_history_h_rdatetime"] = "now()";

		$q = "
				insert into t_material_order_history_h (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		$this->db->exec($q);

		$h_id = $this->db->lastInsertId();

		foreach ($_rows as $k => $v) {
			$columns = array();
			$columns["t_material_order_history_d_h_id"] = "'". addslashes($h_id). "'";
			$columns["t_material_order_history_d_stock_id"] = "'". addslashes($v->tmp_use_stock_summary_stock_id). "'";
			$columns["t_material_order_history_d_quantity"] = "'". addslashes($v->tmp_use_stock_summary_disp_quantity). "'";

			$q = "
					insert into t_material_order_history_d (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
			$this->db->exec($q);
		}

		return $h_id;
	}

	//資材発注メールを送る
	function order_mail($supplier_mail, $p_fns, $supplier_id, $add_msg, $run_kbn)
	{
		//メールを送信する為の準備
		require_once(__DIR__. "/../../models/php_mailer.php");
		$p = new php_mailer();
		$phpmailer = $p->init();

		//送信元表記名
		$phpmailer->FromName = "株式会社パーチ";

		//to
		$phpmailer->addAddress($supplier_mail);

		//件名
		$phpmailer->Subject = "【発注依頼】";

		//発注漏れの場合文言追加
		if ($run_kbn == 2) {
			$phpmailer->Subject .= "発注漏れ分";
		}

		//本文
		$body = "お世話になっております。\n\n";
		$body.= "注文書を添付しました。\n";
		$body.= "（". count($p_fns). " ファイル）\n\n";
		$body.= "ご確認の程よろしくお願いします。\n\n";

		//発注漏れの場合文言追加
		if ($run_kbn == 2) {
			$body.= implode("\n", $add_msg[$supplier_id]);
		}
		$phpmailer->Body = $body;

		//ファイル添付
		foreach ($p_fns as $k => $v) {
			$phpmailer->addAttachment($v);
		}

		//当分の間BCCで自分宛てにメールを飛ばす。不要になればコメントアウト start
		$phpmailer->addBCC("uesugi@perch.co.jp");
		//当分の間BCCで自分宛てにメールを飛ばす。不要になればコメントアウト end

		//送信実行
		if($phpmailer->send()) {
			//成功
			$this->ok_msg[] = "【". $supplier_mail. "】メールの送信成功";
		} else {
			//失敗
			$this->err_msg[] = "【". $supplier_mail. "】メールの送信失敗";
		}
	}

	//通常とは違うデータを出力する場合があるので、あらかじめ用意しておく
	function change_disp_quantity()
	{
		//出力するものとしないものを順に見ていく
		$q = "
				select
					   *
				  from tmp_use_stock_summary a";
		$rows = array();
		if ($r = $this->db->query($q)) {
			$rows = $r->fetchAll();
		}

		foreach ($rows as $k => $v) {
			//計算用のケース数
			$_summary_cs = $v->tmp_use_stock_summary_cs;

			//ここからが特別処理-------------------------------------------------------------
			//ネコハウス家型【111】は外箱だが内箱っぽいので入り数分必要
			if ($v->tmp_use_stock_summary_stock_id == 111) {
				$_summary_cs = $v->tmp_use_stock_summary_ps;
			}
			//ここまでが特別処理-------------------------------------------------------------

			//残総在庫数を算出
			$_quantity_sabun = $v->tmp_use_stock_summary_total_quantity - $_summary_cs;

			//注文する場合の個数を算出
//			$_disp_quantity = ($v->tmp_use_stock_summary_minimum_lot * ceil($_summary_cs / $v->tmp_use_stock_summary_minimum_lot));
			$_disp_quantity = $v->tmp_use_stock_summary_minimum_lot;

			//計算用の処理
			$_calc_quantity = $_quantity_sabun + $v->tmp_use_stock_summary_minimum_lot;

			//基本的に最小ロット数後は100づつ増えていく
			////基本的に最小ロット数後は10づつ増えていく
			while ($_calc_quantity < $v->tmp_use_stock_summary_threshold) {
//				$_calc_quantity = $_calc_quantity + 10;
//				$_disp_quantity = $_disp_quantity + 10;
				$_calc_quantity = $_calc_quantity + 100;
				$_disp_quantity = $_disp_quantity + 100;
			}

			//表示するかしないかの判断
			$_status = 0;

			//在庫数が0より下回った場合は注文する
			if ($_quantity_sabun <= 0) {
				$_status = 1;
			}

			//閾値が設定されている場合のみチェックする
			//在庫数が閾値を下回った場合は注文
			if ($v->tmp_use_stock_summary_threshold) {
				if ($_quantity_sabun <= $v->tmp_use_stock_summary_threshold) {
					$_status = 1;
				}
			}

			$q = "
				update tmp_use_stock_summary
				   set tmp_use_stock_summary_disp_quantity = ". $_disp_quantity. "
					  ,tmp_use_stock_summary_status = ". $_status. "
				 where tmp_use_stock_summary_id = ". $v->tmp_use_stock_summary_id;
			$this->db->exec($q);
		}
	}
}
