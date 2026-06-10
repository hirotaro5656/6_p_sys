<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->request["m_user_status"] = 1;
		$this->search();
	}

	function search()
	{
		$m = new mapper_m_user();
		$this->_search($m, $this->create_map());
	}

	function detail()
	{
		//input
		$id = $this->request["m_user_id"];

		$m = new mapper_m_user();
		$o = $m->find($id);

		//messages
		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		//response
		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/detail.php";
	}

	function input()
	{
		$id = $this->request["m_user_id"];

		$m = new mapper_m_user();
		$o = $m->find($id);

		//messages
		if ($this->request["ref"] == "register") {
			$this->view->messages[] = "登録しました。";
		}

		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		//input
		$id = $this->request["m_user_id"];

		$m = new mapper_m_user();
		$o = $m->find($id);
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->m_user_ruser = $this->user->m_user_id;
		$o->m_user_uuser = $this->user->m_user_id;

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
			$this->view->vars["m"] = $o;
			$this->view->html = $this->templateDir. "/input.php";
		} else {
			$this->db->exec("commit");
//			$this->view->vars["location"] = $this->moduleId. "?a=detail&m_user_id=". $o->m_user_id. "&ref=register". $map["etc"];
			$this->view->vars["location"] = $this->moduleId. "?a=input&m_user_id=". $o->m_user_id. "&ref=register". $map["etc"];
			$this->view->html = "html/redirect.php";
		}
	}

	function del()
	{
		$id = $this->request["m_user_id"];

		$m = new mapper_m_user();
		$m->del($id);

		$this->view->html = "html/del.php";
	}

	function authority()
	{
		$id = $this->request["m_user_id"];

		$m = new mapper_m_user();
		$o = $m->find($id);

		$m_authority = new mapper_m_authority();
		$m_authorities = $m_authority->search(array("limit" => 10000));

		if ($this->request["ref"] == "authority_r") {
			$this->view->messages[] = "登録しました";
		}

		$this->view->vars["m"] = $o;
		$this->view->vars["m_authorities"] = $m_authorities;
		$this->view->html = $this->templateDir. "/authority.php";

		//ただし！管理者は設定不要
		if ($o->m_user_id == 1) {
			$this->view->html = $this->templateDir. "/authority_admin.php";
		}
	}

	function authority_r()
	{
		//input
		$id = $aro = $this->request["m_user_id"];
		$acos = $this->request["acos"];

		$m = new mapper_m_user();
		$o = $m->find($id);
		$o->trn_authorities = array();
		if ($acos && is_array ($acos)) {
			foreach ($acos as $aco) {
				$o->trn_authorities[] = array("t_authority_aco" => $aco);
			}
		}
		$m->update_authority($o);

		$errors = array();
		//今のところエラーを考慮していない
		if ($errors) {
			$this->view->vars["m"] = $o;
			$this->view->errors = $errors;
			$this->view->html = $this->templateDir. "/authority.php";
		} else {
			$map = $this->view->vars["map"];
			$this->view->vars["location"] = $this->moduleId. "?a=authority&ref=authority_r&m_user_id=". $o->m_user_id. $map["etc"];
			$this->view->html = "html/redirect.php";
		}
	}

	function create_map()
	{
		return array(
					 "m_user.m_user_account.like" => "m_user_account"
					,"m_user.m_user_name.like" => "m_user_name"
					,"m_user.m_user_status" => "m_user_status"
				);
	}

	//ユーザーアカウント検索
	function aj_m_user_account_search()
	{
		$m_user_account = $this->request["m_user_account"];

		$m = new mapper_m_user();
		$o = $m->m_user_account_search($m_user_account);
		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	//デフォルトページのデータを取得する
	function default_page_list()
	{
		$m = new mapper_m_authority();
		$r = $m->page_list();

		$rows = array();
		foreach ($r as $v) {
			$rows[$v->m_authority_id] = $v->m_authority_name;
		}
		return $rows;
	}
}
