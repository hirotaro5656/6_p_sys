<?php
class module extends _module
{
	function init()
	{
		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->search();
	}

	function search()
	{
		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$m = new mapper_t_period_plan();
		$this->_search($m, $this->create_map());

		//期間計画ごとの受注Noを処理
		$period_order_ids = array();
		foreach ($m->order_ids as $k => $v) {
			$period_order_ids[$v->t_period_plan_h_id][] = $v->t_order_d_h_id;
		}
		$this->view->vars["period_order_ids"] = $period_order_ids;

		//期間計画ごとの週間作業計画を処理
		$period_plan_ids = array();
		foreach ($m->period_plan_ids as $k => $v) {
			$period_plan_ids[$v->t_weekly_work_plan_o_period_plan_h_id][] = $v->t_weekly_work_plan_h_id;
		}
		$this->view->vars["period_plan_ids"] = $period_plan_ids;
	}

	function create()
	{
		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/create.php";
	}

	function create_register()
	{
		$m = new mapper_t_period_plan();
		$o = new stdClass();

		//元の値を画面リクエストで入れなおす
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_period_plan_h_ruser = $this->user->m_user_id;
		$o->t_period_plan_h_uuser = $this->user->m_user_id;

		//データ登録・更新
		$errors = array();
		if ($m->create_verify($o)) {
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
			$this->view->html = $this->templateDir. "/create.php";
		} else {
			$this->db->exec("commit");
			$request["ref"] = "register";
			$this->view->vars["location"] = $this->moduleId. "?a=execute&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}

	function detail()
	{
		$id = (int)$this->request["t_period_plan_h_id"];

		//受注ごとの納期ベースのデータを全取得
		$m = new mapper_t_period_plan();
		$this->view->vars["list"] = $m->find_list_noki($id);
		$o = $this->view->vars["list"][0];

		//片段サイズ・積層数毎、商品毎のデータを取得
		$this->view->vars["list_sagyo"] = $m->find_list_sagyo($id);

		$this->view->layout = "layout/popup.php";

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/detail.php";
	}

	function weekly_work_plan()
	{
		$prm = "&work_plan_date=". $this->request["work_plan_date"];
		foreach ($this->request["t_period_plan_h_ids"] as $k => $v) {
			$prm .= "&t_period_plan_h_ids[]=". $v;
		}

		//別のモジュールへ飛ぶ
		$this->view->vars["location"] = "/production_control/t_weekly_work_plan?a=create". $prm;
		$this->view->html = "html/redirect.php";
	}

	function printing()
	{
		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/print.php";
	}

	function pdf_output()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//PDF作成準備
		$c = "mapper_pdf_t_period_plan_". $o->pdf_kbn;
		require app::$appDir. "/mapper/t_period_plan/". $c. ".php";
		$m = new $c();

		//出力準備
		if ($m->verify($o)) {
			$_from = $o->nengetsu. "-01";
			$_to = date("Y-m-t", strtotime($_from));

			//指定された年月の期間計画情報を取得
			$pp = new mapper_t_period_plan();

			$c = array();
			$c["t_period_plan_h.t_period_plan_h_seisan_shuryo_date.from"] = $_from;
			$c["t_period_plan_h.t_period_plan_h_seisan_shuryo_date.to"] = $_to;
			$c["order"] = -1;
			$c["limit"] = constant::$no_limit;

			//週間作業予定データを取得
			$m->list = $pp->search($c);

			//その他の必要情報を渡す
			$m->templateDir = $this->templateDir;
		}
		$errors = $m->errors;

		//response
		if ($errors) {
			$this->view->errors = $errors;
			$this->view->html = $this->templateDir. "/print.php";
		} else {
			//出力
			$m->output($o);

			$this->view->vars["n"] = $m->dl_file_nm;
			$this->view->html = "html/pdf_display.php";
//			$this->view->html = "html/download.php";
		}
	}

	function create_map()
	{
		return array(
					 "t_period_plan_h.t_period_plan_h_status" => "t_period_plan_h_status"
					,"t_period_plan_h.t_period_plan_h_seisan_shuryo_date.from" => "t_period_plan_h_seisan_shuryo_date_from"
					,"t_period_plan_h.t_period_plan_h_seisan_shuryo_date.to" => "t_period_plan_h_seisan_shuryo_date_to"
				);
	}
}
