<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		//7.ジューテック、8.モノタロウ
		$m = new mapper_m_client();
		$rows = $m->search(array("m_client.m_client_id.arr" => array(7, 8)));

		$l = array();
		foreach ($rows as $k => $v) {
			$l[$v->m_client_id] = $v->m_client_nm;
		}
		$this->view->vars["m_client_list_pulldown"] = $l;

		//注文部署リスト取得
		$m = new mapper_t_order_yojo();
		$_d = $m->division_list("yojo_". $this->request["t_order_h_client_id"]);

		$d = array();
		$d_d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " ". $v->m_names_nm;
			$d_d[$v->m_names_id] = $v->m_names_nm;
		}
		$this->view->vars["m_names_division_list_pulldown"] = $d;
		$this->view->vars["m_names_division_list_disp_pulldown"] = $d_d;

		//送り先リスト取得
		$m = new mapper_t_order_yojo();
		$_d = $m->destination_list("yojo_". $o->t_order_h_client_id. "_send", $o->t_order_h_division_id);

		$d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " 【". $v->m_names_nm. "】 ". $v->m_names_free_area_2. " ". $v->m_names_free_area_3;
		}
		$this->view->vars["m_names_destination_list_pulldown"] = $d;

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->request["t_order_h_status"] = "1";
		$this->request["t_order_h_kbn"] = "2";
		$this->search();
	}

	function search()
	{
		$m = new mapper_t_order_yojo();
		$this->_search($m, $this->create_map());

		//メール送信履歴Noを処理
		$yojo_org_mail_send_ids = array();
		foreach ($m->yojo_org_mail_send_ids as $k => $v) {
			$yojo_org_mail_send_ids[$v->t_order_meta_h_h_id] = $v->t_order_meta_h_value;
		}
		$this->view->vars["yojo_org_mail_send_ids"] = $yojo_org_mail_send_ids;
	}

	//ジューテック検索ボタン
	function j_search()
	{
		$this->request["t_order_h_status"] = "1";
		$this->request["t_order_h_kbn"] = "2";

		$this->request["t_order_h_client_id"] = "7";

		//本日の場合
		if ($this->request["month"] == "honjitu") {
			$this->request["t_order_h_issue_date_from"] = date("Y-m-d");
			$this->request["t_order_h_issue_date_to"] = date("Y-m-d");

		//先月の場合
		} elseif ($this->request["month"] == "sengetu") {
			//21日を境界日とする
			if (date("d") > 21) {
				//11-21以降の場合 10-21～11-20
				$from = date("Y-m-", strtotime("-1 month")). "21";
				$to = date("Y-m-", strtotime("-1 month")). "20";
			} else {
				//11-21以前の場合 09-21～10-20
				$from = date("Y-m-", strtotime("-2 month")). "21";
				$to = date("Y-m-", strtotime("-1 month")). "20";
			}
			$this->request["t_order_d_kibo_noki_date_from"] = $from;
			$this->request["t_order_d_kibo_noki_date_to"] = $to;

		//それ以外は当月
		} else {
			//21日を境界日とする
			if (date("d") > 21) {
				//11-22以降の場合 11-21～12-20
				$from = date("Y-m-"). "21";
				$to = date("Y-m-", strtotime("+1 month")). "20";
			} else {
				//11-21以前の場合 10-21～11-20
				$from = date("Y-m-", strtotime("-1 month")). "21";
				$to = date("Y-m-"). "20";
			}
			$this->request["t_order_d_kibo_noki_date_from"] = $from;
			$this->request["t_order_d_kibo_noki_date_to"] = $to;
		}

		$this->search();
	}

	function input()
	{
		$id = (int)$this->request["t_order_h_id"];

		//受注ごとのデータを全取得
		$m = new mapper_t_order_yojo();
		$this->view->vars["list"] = $m->find_list($id);
		$o = $this->view->vars["list"][0];

		//受注ヘッダーメタ情報を取得
		$this->view->vars["meta_h_list"] = $m->find_meta_h_list($id);

		//注文部署リスト取得
		$_d = $m->division_list("yojo_". $o->t_order_h_client_id);

		$d = array();
		$d_d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " ". $v->m_names_nm;
			$d_d[$v->m_names_id] = $v->m_names_nm;
		}
		$this->view->vars["m_names_division_list_pulldown"] = $d;
		$this->view->vars["m_names_division_list_disp_pulldown"] = $d_d;

		//送り先リスト取得
		$m = new mapper_t_order_yojo();
		$_d = $m->destination_list("yojo_". $o->t_order_h_client_id. "_send", $o->t_order_h_division_id);

		$d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " 【". $v->m_names_nm. "】 ". $v->m_names_free_area_2. " ". $v->m_names_free_area_3;
		}
		$this->view->vars["m_names_destination_list_pulldown"] = $d;

		//商品リスト取得
		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_abbreviation_list($o->m_client_id);

		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		//新規登録時のみ
		if (!$id) {
			$o = new stdClass;
			//発行日は本日をセット
			$o->t_order_h_issue_date = date("Y-m-d");

			//生産工場は滋賀工場をセット
			$o->t_order_h_production_factory_id = 2;
		}

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		$id = (int)$this->request["t_order_h_id"];

		$m = new mapper_t_order_yojo();
		$o = $m->find_h($id);

		//元の値を画面リクエストで入れなおす
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->t_order_h_ruser = $this->user->m_user_id;
		$o->t_order_h_uuser = $this->user->m_user_id;

		//アップロードファイル
		$fo = new stdClass;
		foreach ($_FILES["upfile"] as $k => $v) {
			$fo->{$k} = $v;
		}

		//データ登録・更新
		$errors = array();
		if ($m->verify($o, $fo)) {
			$this->db->exec("begin");

			if (!$m->register($o)) {
				$errors = $m->messages;
			}

			if (strlen($fo->tmp_name)) {
				//登録情報に問題がない場合ファイルを移動
				$tmp_dir = cns_yojo_pdf_path. "/";
				$org_fn = $tmp_dir. $o->t_order_h_id. "_org.pdf";
				$re_fn = $tmp_dir. $o->t_order_h_id. "_re.pdf";

				move_uploaded_file($fo->tmp_name, $org_fn);

				//オリジナルファイルをコピーしてReFAX用ファイルを作成
				copy($org_fn, $re_fn);

				//権限を変更
				chmod($org_fn, 0755);
				chmod($re_fn, 0755);

				//ReFAX用ファイルに追記
				$m_p = new mapper_t_order_yojo_pdf();
				$m_p->add_re_pdf($o, $re_fn);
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
		$this->view->vars["m_product_list_pulldown"] = $m->product_abbreviation_list($o->t_order_h_client_id);

		//注文部署リスト取得
		$m = new mapper_t_order_yojo();
		$_d = $m->division_list("yojo_". $o->t_order_h_client_id);

		$d = array();
		$d_d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " ". $v->m_names_nm;
			$d_d[$v->m_names_id] = $v->m_names_nm;
		}
		$this->view->vars["m_names_division_list_pulldown"] = $d;
		$this->view->vars["m_names_division_list_disp_pulldown"] = $d_d;

		//送り先リスト取得
		$m = new mapper_t_order_yojo();
		$_d = $m->destination_list("yojo_". $o->t_order_h_client_id. "_send", $o->t_order_h_division_id);

		$d = array();
		foreach ($_d as $k => $v) {
			$d[$v->m_names_id] = $v->m_names_free_area_6. " 【". $v->m_names_nm. "】 ". $v->m_names_free_area_2. " ". $v->m_names_free_area_3;
		}
		$this->view->vars["m_names_destination_list_pulldown"] = $d;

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

	//PDF表示
	function pdf_display()
	{
		$id = $this->request["t_order_h_id"];
		$pdf_kbn = $this->request["pdf_kbn"];

		$this->view->vars["n"] = cns_yojo_pdf_path. "/". $id. $pdf_kbn. ".pdf";

		$this->view->layout = "layout/popup.php";
		$this->view->html = "html/pdf_display.php";
	}

	function create_map()
	{
		return array(
					 "t_order_h.t_order_h_status" => "t_order_h_status"
					,"t_order_h.t_order_h_client_id.num" => "t_order_h_client_id"
					,"t_order_h.t_order_h_kbn.num" => "t_order_h_kbn"
					,"t_order_h.t_order_h_order_no" => "t_order_h_order_no"
					,"t_order_h.t_order_h_division_id.num" => "t_order_h_division_id"

					,"t_order_h.t_order_h_issue_date.from" => "t_order_h_issue_date_from"
					,"t_order_h.t_order_h_issue_date.to" => "t_order_h_issue_date_to"

					,"t_order_d.t_order_d_kibo_noki_date.from" => "t_order_d_kibo_noki_date_from"
					,"t_order_d.t_order_d_kibo_noki_date.to" => "t_order_d_kibo_noki_date_to"
				);
	}
}
