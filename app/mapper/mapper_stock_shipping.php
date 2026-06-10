<?php
class mapper_stock_shipping extends _mapper
{
	function __construct()
	{
		parent::__construct();
	}

	function shipping_kakutei($o)
	{
		$errors = array();

		//入力チェック
		$q = "
				select
					   *
				  from t_tmp_shipping_h a
				 where a.t_tmp_shipping_h_id = ". $o->t_tmp_shipping_h_id;
		$s = $this->db->query($q);
		$_o = $s->fetch();

		//処理済みチェック
		if ($_o->t_tmp_shipping_h_status) {
			$errors[] = "このデータは処理済みです。";
		}

		//納品日チェック
		if ($_o->t_tmp_shipping_h_delivery_date == "0000-00-00") {
			$errors[] = "納品日を入力してください。";
		}

//在庫ができるまでは出荷後に打ち込むことになりそうな為、マイナスを許容する
//		//在庫数が足りない場合はエラー
//		$q = "
//				select
//					   count(*) cnt
//				  from t_tmp_shipping_h a
//			inner join t_tmp_shipping_d b
//					on a.t_tmp_shipping_h_id = b.t_tmp_shipping_d_h_id
//
//			 left join t_product_stock_history c
//					on b.t_tmp_shipping_d_product_stock_history_id = c.t_product_stock_history_id
//
//				 where t_tmp_shipping_h_id = ". (int)$o->t_tmp_shipping_h_id. "
//				   and (c.t_product_stock_history_cs - b.t_tmp_shipping_d_cs) < 0";
//		$s = $this->db->query($q);
//		$_o = $s->fetch();
//
//		if ($_o->cnt > 0) {
//			$errors[] = "出荷数が在庫数を上回っているデータがあります。";
//		}

		if (!count($errors)) {
			//トランザクションは呼び出し元で実行
			//在庫数を減らす
			$q = "
					update
						   t_product_stock_history a
				 left join t_tmp_shipping_d b
						on a.t_product_stock_history_id = b.t_tmp_shipping_d_product_stock_history_id

					   set a.t_product_stock_history_cs = a.t_product_stock_history_cs - b.t_tmp_shipping_d_cs

					 where b.t_tmp_shipping_d_h_id = ". (int)$o->t_tmp_shipping_h_id;
			$this->db->exec($q);

			//出荷データを作成
			$q = "
					insert into t_product_shipping_history
						select
							   null
							  ,a.t_tmp_shipping_h_id
							  ,b.t_tmp_shipping_d_id
							  ,a.t_tmp_shipping_h_delivery_date
							  ,b.t_tmp_shipping_d_cs
							  ,null
							  ,now()
							  ,". $o->t_product_shipping_history_ruser. "
						  from t_tmp_shipping_h a

					inner join t_tmp_shipping_d b
							on a.t_tmp_shipping_h_id = b.t_tmp_shipping_d_h_id

						 where a.t_tmp_shipping_h_id = ". (int)$o->t_tmp_shipping_h_id;
			$this->db->exec($q);

			//仮出荷データのステータスを変更
			$q = "
					update
						   t_tmp_shipping_h
					   set t_tmp_shipping_h_status = '1'
					 where t_tmp_shipping_h_id = ". (int)$o->t_tmp_shipping_h_id;
			$this->db->exec($q);
		 }

		$o->errors = $errors;

		return $o;
	}

	function shipping_sashimodoshi($id)
	{
		//トランザクションは呼び出し元で実行
		//在庫数を戻す
		$q = "
				update
					   t_product_stock_history a
			 left join t_tmp_shipping_d b
					on a.t_product_stock_history_id = b.t_tmp_shipping_d_product_stock_history_id

				   set a.t_product_stock_history_cs = a.t_product_stock_history_cs + b.t_tmp_shipping_d_cs

				 where b.t_tmp_shipping_d_h_id = ". (int)$id;
		$this->db->exec($q);

		//出荷データを削除
		$q = "
				delete
				  from t_product_shipping_history
				 where t_product_shipping_history_tmp_shipping_h_id = ". (int)$id;
;		$this->db->exec($q);

		//仮出荷データのステータスを変更
		$q = "
				update
					   t_tmp_shipping_h
				   set t_tmp_shipping_h_status = '0'
				 where t_tmp_shipping_h_id = ". (int)$id;
		$this->db->exec($q);
	}
}
