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
		$this->request["t_weekly_work_plan_h_status"] = "1";
		$this->search();
	}

	//データ更新時のみ
	function input()
	{
		$id = (int)$this->request["t_weekly_work_plan_h_id"];

		//リスト情報をセット
		$m = new mapper_t_weekly_work_plan();
		$this->view->vars["sakusei_data"] = $m->find_list($id);

		//ヘッダー情報をセット
		$this->view->vars["m"] = $this->view->vars["sakusei_data"][0];

		//週間作業予定作成元idを取得
		$this->view->vars["t_period_plan_h_ids"] = $m->t_weekly_work_plan_o_info($id);

		//作業情報をセット
		$this->set_list_sagyo($this->view->vars["t_period_plan_h_ids"], $this->view->vars["m"]->t_weekly_work_plan_h_start_date);

		//作業実績をセット
		$m_p = new mapper_t_weekly_work_performance();
		$this->view->vars["jisseki_data"] = $m_p->find_list($id);

		//休日を取得
		$m_h = new mapper_m_holiday_calendar();
		$this->view->vars["holiday"] = $m_h->holiday_list(2, date("Y", strtotime($this->view->vars["m"]->t_weekly_work_plan_h_start_date)));

		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$this->view->html = $this->templateDir. "/input.php";
	}

	//新規作成の導線は期間計画からのみ
	function create()
	{
		$ids = $this->request["t_period_plan_h_ids"];
		$work_plan_date = $this->request["work_plan_date"];

		//週間作業予定作成元idをセット
		$this->view->vars["t_period_plan_h_ids"] = $this->request["t_period_plan_h_ids"];

		//作業情報をセット
		$this->set_list_sagyo($ids, $work_plan_date);

		//休日を取得
		$m_h = new mapper_m_holiday_calendar();
		$this->view->vars["holiday"] = $m_h->holiday_list(2, date("Y", strtotime($work_plan_date)));

		$this->view->html = $this->templateDir. "/input.php";
	}

	//作業情報をセット
	function set_list_sagyo($ids, $work_plan_date)
	{
		//片段サイズ・積層数毎、商品毎のデータを取得
		$m = new mapper_t_period_plan();
		$this->view->vars["list_sagyo"] = $m->find_list_sagyo(implode(",", $ids));

		$katadan_su = array();
		$sekiso_su = array();
		$cut_su = array();
		foreach ($this->view->vars["list_sagyo"] as $k => $v) {
			//商品に対し設定がされている物のみ
			if (strlen($v->t_period_plan_d_katadan_size)) {
				//片段用の数量
				$katadan_su[$v->t_period_plan_d_katadan_size] = $katadan_su[$v->t_period_plan_d_katadan_size] + $v->t_period_plan_d_katadan_su;
				//積層用の数量
				$sekiso_su[$v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su] = $sekiso_su[$v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su] + $v->t_period_plan_d_block_su;
				//カット用の数量
				$cut_su[$v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su] = $cut_su[$v->t_period_plan_d_katadan_size. "_". $v->m_product_standard_sekiso_su] + $v->t_period_plan_d_core_su;
			}
		}

		//各作業ごとの合計数量
		$this->view->vars["list_katadan"] = $katadan_su;
		$this->view->vars["list_sekiso"] = $sekiso_su;
		$this->view->vars["list_cut"] = $cut_su;

		//選択された日付の日曜日～土曜日を取得
		$week_no = date("w", strtotime($work_plan_date));
		$this->view->vars["start_date"] = date("Y-m-d", strtotime("-". $week_no. " day", strtotime($work_plan_date)));
		$this->view->vars["end_date"] = date("Y-m-d", strtotime("+". (6 - $week_no). " day", strtotime($work_plan_date)));
	}

	function register()
	{
		$id = (int)$this->request["t_weekly_work_plan_h_id"];

		$m = new mapper_t_weekly_work_plan();

		//元の値を画面リクエストで入れなおす
		$o = new stdClass();
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_weekly_work_plan_h_ruser = $this->user->m_user_id;
		$o->t_weekly_work_plan_h_uuser = $this->user->m_user_id;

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

			$this->view->html = $this->templateDir. "/error.php";
		} else {
			$this->db->exec("commit");
			$this->view->vars["location"] = $this->moduleId. "?a=input&t_weekly_work_plan_h_id=". $o->t_weekly_work_plan_h_id. "&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}

	function search()
	{
		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$m = new mapper_t_weekly_work_plan();
		$this->_search($m, $this->create_map());
	}

	function create_map()
	{
		return array(
					 "t_weekly_work_plan_h.t_weekly_work_plan_h_status" => "t_weekly_work_plan_h_status"
				);
	}

	//生産計画表PDF出力
	function pdf_output()
	{
		$id = (int)$this->request["t_weekly_work_plan_h_id"];

		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//PDF作成準備
		$c = "mapper_pdf_t_weekly_work_plan_". $o->pdf_kbn;
		require app::$appDir. "/mapper/t_weekly_work_plan/". $c. ".php";
		$m = new $c();

		//週間作業予定を取得--------------------------------------------
		$_m = new mapper_t_weekly_work_plan();
		$m->sakusei_data = $_m->find_list($id);

		//ヘッダー情報をセット
		$m->m = $m->sakusei_data[0];

		//週間作業予定作成元idを取得
		$ids = $_m->t_weekly_work_plan_o_info($id);

		//作業情報をセット
		$this->set_list_sagyo($ids, $m->sakusei_data[0]->t_weekly_work_plan_h_start_date);

		//各作業ごとの合計数量
		$m->list_katadan = $this->view->vars["list_katadan"];
		$m->list_sekiso = $this->view->vars["list_sekiso"];
		$m->list_cut = $this->view->vars["list_cut"];

		//選択された日付の日曜日～土曜日を取得
		$m->start_date = $this->view->vars["start_date"];
		$m->end_date = $this->view->vars["end_date"];

		//週間作業予定作成元データを取得
		$m->list_sagyo = $this->view->vars["list_sagyo"];

		//休日を取得
		$_m = new mapper_m_holiday_calendar();
		$m->holiday_data = $_m->holiday_list(2, date("Y", strtotime($m->sakusei_data[0]->t_weekly_work_plan_h_start_date)));

		//週間作業実績を取得--------------------------------------------
		//作業実績をセット
		$m_p = new mapper_t_weekly_work_performance();
		$m->jisseki_data = $m_p->find_list($id);

		//その他の必要情報を渡す
		$m->templateDir = $this->templateDir;

		//出力
		$m->output($o);

		$this->view->vars["n"] = $m->dl_file_nm;
		$this->view->html = "html/pdf_display.php";
//		$this->view->html = "html/download.php";
	}
}
