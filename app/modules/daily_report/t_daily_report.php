<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		//全メーカー取得
		$m = new mapper_m_client();
		$this->view->vars["m_client_list_pulldown"] = $m->client_list();

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->request["t_daily_report_h_status"] = "1";
		$this->search();
	}

	function search()
	{
		$m = new mapper_t_daily_report();
		$this->_search($m, $this->create_map());
	}

	function input()
	{
		$id = (int)$this->request["t_daily_report_h_id"];

		//日報ごとのデータを全取得
		$m = new mapper_t_daily_report();
		$this->view->vars["list"] = $m->find_list($id);
		$o = $this->view->vars["list"][0];

		//商品リスト取得
		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_abbreviation_list($o->m_client_id);

		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		$id = (int)$this->request["t_daily_report_h_id"];

		$m = new mapper_t_daily_report();
		$o = $m->find_h($id);

		//元の値を画面リクエストで入れなおす
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_daily_report_h_ruser = $this->user->m_user_id;
		$o->t_daily_report_h_uuser = $this->user->m_user_id;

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
			$this->view->vars["location"] = $this->moduleId. "?a=input&t_daily_report_h_id=". $o->t_daily_report_h_id. "&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}

	function data_reset($o)
	{
		//商品リスト取得
		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_abbreviation_list($o->t_daily_report_h_client_id);

		//ヘッダーなどの単一データを再セット
		$this->view->vars["m"] = $o;

		//データを表示させるために再セット
		//ちょっと無理やりだけどまぁいいや
		//mはそのまま行けそうだけどlistが再セットが必要
		$col = array();
		//まずは明細項目名を取得
		foreach ($o as $k => $v) {
			if (substr($k, 0, 16) == "t_daily_report_d") {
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
					 "t_daily_report_h.t_daily_report_h_status" => "t_daily_report_h_status"
					,"t_daily_report_h.t_daily_report_h_client_id.num" => "t_daily_report_h_client_id"
					,"t_daily_report_h.t_daily_report_h_client_working_date.from" => "t_daily_report_h_client_working_date_from"
					,"t_daily_report_h.t_daily_report_h_client_working_date.to" => "t_daily_report_h_client_working_date_to"
				);
	}
}
