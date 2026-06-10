<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		//全メーカー取得
//		$m = new mapper_m_client();
//		$this->view->vars["m_client_list_pulldown"] = $m->client_list();

		//1.アイリス、2.アイリスプラザ、3.コーチョー、4.ニトリ、5.ダイソー、6.エーワンパッケージ
		$m = new mapper_m_client();
		$rows = $m->search(array("m_client.m_client_id.arr" => array(1, 2, 3, 4, 5, 6)));

		$l = array();
		foreach ($rows as $k => $v) {
			$l[$v->m_client_id] = $v->m_client_nm;
		}
		$this->view->vars["m_client_list_pulldown"] = $l;

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->request["t_order_h_status"] = "1";
		$this->request["t_order_h_kbn"] = "1";
		$this->search();
	}

	function search()
	{
		$m = new mapper_t_order();
		$this->_search($m, $this->create_map());

		//受注Noごとの期間計画Noを処理
		$order_ids = array();
		//消えた週間作業予定Noがあった場合、期間計画にデータを持っている
		$weekly_del_work_plan_ids = array();
		foreach ($m->order_ids as $k => $v) {
			$order_ids[$v->t_order_h_id][] = $v->t_period_plan_h_id;
			$weekly_del_work_plan_ids[$v->t_order_h_id] = $v->t_period_plan_h_weekly_work_plan_id;
		}
		$this->view->vars["order_ids"] = $order_ids;
		$this->view->vars["weekly_del_work_plan_ids"] = $weekly_del_work_plan_ids;

		//受注Noごとの週間作業予定Noを処理
		$weekly_work_plan_ids = array();
		foreach ($m->weekly_work_plan_ids as $k => $v) {
			$weekly_work_plan_ids[$v->t_order_h_id][] = $v->t_weekly_work_plan_o_h_id;
		}
		$this->view->vars["weekly_work_plan_ids"] = $weekly_work_plan_ids;
	}

	function input()
	{
		$id = (int)$this->request["t_order_h_id"];

		//受注ごとのデータを全取得
		$m = new mapper_t_order();
		$this->view->vars["list"] = $m->find_list($id);
		$o = $this->view->vars["list"][0];

		//商品リスト取得
		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_nm_list($o->m_client_id);

		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		$id = (int)$this->request["t_order_h_id"];

		$m = new mapper_t_order();
		$o = $m->find_h($id);

		//元の値を画面リクエストで入れなおす
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_order_h_ruser = $this->user->m_user_id;
		$o->t_order_h_uuser = $this->user->m_user_id;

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

			//入力データを再セット
			$this->data_reset($o);
		} else {
			$this->db->exec("commit");
			$this->view->vars["location"] = $this->moduleId. "?a=input&t_order_h_kbn=". $o->t_order_h_kbn. "&t_order_h_id=". $o->t_order_h_id. "&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}

	function data_reset($o)
	{
		//商品リスト取得
		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_nm_list($o->t_order_h_client_id);

		//ヘッダーなどの単一データを再セット
		$this->view->vars["m"] = $o;

		//データを表示させるために再セット
		//ちょっと無理やりだけどまぁいいや
		//mはそのまま行けそうだけどlistが再セットが必要
		$col = array();
		//まずは明細項目名を取得
		foreach ($o as $k => $v) {
			if (substr($k, 0, 9) == "t_order_d") {
				$col[] = $k;
			}
		}

		$r = array();
		//各項目ごとにデータ配列を持っている
		//まずは配列数を取得
		$cnt = count($o->{$col[0]});
		for ($i = 0; $i < $cnt; $i++) {
			$l = new stdClass();
			//オブジェクトに入れなおす
			foreach ($col as $k => $v) {
				$l->{$v} = $o->{$v}[$i];
			}
			$r[] = $l;
		}

		//入力された明細データを再セット
		$this->view->vars["list"] = $r;
	}

	function create_map()
	{
		return array(
					 "t_order_h.t_order_h_status" => "t_order_h_status"
					,"t_order_h.t_order_h_client_id.num" => "t_order_h_client_id"
					,"t_order_h.t_order_h_kbn.num" => "t_order_h_kbn"
				);
	}
}
