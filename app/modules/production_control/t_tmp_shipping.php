<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		//全メーカー取得
		$m = new mapper_m_client();
		$this->view->vars["m_client_list_pulldown"] = $m->client_list();

		//状況
		$this->view->vars["t_tmp_shipping_h_status_pulldown"] = array(0 => "未出荷", 1 => "出荷");

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->request["t_tmp_shipping_h_status"] = "0";
		$this->search();
	}

	function search()
	{
		$m = new mapper_t_tmp_shipping();
		$this->_search($m, $this->create_map());
	}

	//データ更新時はここへ来る
	function input()
	{
		$id = $this->request["t_tmp_shipping_h_id"];

		//仮出荷データを取得
		$m = new mapper_t_tmp_shipping();
		$this->view->vars["tmp_shipping_list"] = $m->find_list($id);
		$o = $this->view->vars["tmp_shipping_list"][0];

		//メーカー毎の在庫データを取得
		$c = array();
		$c["m_product.m_product_client_id.num"] = (int)$o->t_tmp_shipping_h_client_id;
		$c["limit"] = constant::$no_limit;

		$m = new mapper_t_product_stock_history();
		$this->view->vars["list"] = $m->search($c);

		//messages
		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		} elseif ($this->request["ref"] == "sashimodoshi") {
			$this->view->messages[] = "差し戻しました。";
		}

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/input.php";
	}

	//新規登録時にメーカーを変更するとここへ来る
	function new_input()
	{
		$id = $this->request["t_tmp_shipping_h_client_id"];

		//メーカー毎の在庫データを取得
		$c = array();
		$c["m_product.m_product_client_id.num"] = (int)$id;
		$c["limit"] = constant::$no_limit;

		$m = new mapper_t_product_stock_history();
		$this->view->vars["list"] = $m->search($c);

		//ちょっと無理やりだけどclassを生成してセットする
		$o = new stdClass();
		$o->t_tmp_shipping_h_client_id = $id;
		$this->view->vars["m"] = $o;

		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		$id = (int)$this->request["t_tmp_shipping_h_id"];

		$m = new mapper_t_tmp_shipping();
		$o = $m->find($id);

		//元の値を画面リクエストで入れなおす
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_tmp_shipping_h_ruser = $this->user->m_user_id;
		$o->t_tmp_shipping_h_uuser = $this->user->m_user_id;

		//データ登録・更新
		$errors = array();
		if ($m->verify($o)) {
			$this->db->exec("begin");
			if (!$m->register($o)) {
				$errors = $m->messages;
			}
		}
		$errors = $m->errors;

		//response
		if ($errors) {
			$this->db->exec("rollback");
			$this->view->errors = $errors;
			$this->view->html = $this->templateDir. "/input.php";
		} else {
			$this->db->exec("commit");
			$this->view->vars["location"] = $this->moduleId. "?a=input&t_tmp_shipping_h_id=". $o->t_tmp_shipping_h_id. "&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}

	function create_map()
	{
		return array(
					 "t_tmp_shipping_h.t_tmp_shipping_h_delivery_date.from" => "t_tmp_shipping_h_delivery_date_from"
					,"t_tmp_shipping_h.t_tmp_shipping_h_delivery_date.to" => "t_tmp_shipping_h_delivery_date_to"
					,"t_tmp_shipping_h.t_tmp_shipping_h_client_id.num" => "t_tmp_shipping_h_client_id"
					,"t_tmp_shipping_h.t_tmp_shipping_h_status.num" => "t_tmp_shipping_h_status"
				);
	}

	function sashimodoshi()
	{
		$id = (int)$this->request["t_tmp_shipping_h_id"];

		//トランザクション開始
		$this->db->exec("begin");

		$m = new mapper_stock_shipping();
		$o = $m->shipping_sashimodoshi($id);

		$this->db->exec("commit");
		$this->view->vars["location"] = $this->moduleId. "?a=input&t_tmp_shipping_h_id=". $id. "&ref=sashimodoshi";
		$this->view->html = "html/redirect.php";
	}
}
