<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		$this->view->vars["m_names_kbns_pulldown"] = constant::$m_names_kbn_s;

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->view->html = $this->templateDir. "/search.php";
	}

	function search()
	{
		$m = new mapper_m_names();
		$this->_search($m, $this->create_map());
	}

	function detail()
	{
		//input
		$id = $this->request["m_names_id"];

		$m = new mapper_m_names();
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
		$id = $this->request["m_names_id"];

		$m = new mapper_m_names();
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
		$id = $this->request["m_names_id"];

		$m = new mapper_m_names();
		$o = $m->find($id);
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}
		$o->m_names_ruser = $this->user->m_user_account;
		$o->m_names_uuser = $this->user->m_user_account;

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
			$this->view->vars["location"] = $this->moduleId. "?a=input&m_names_id=". $o->m_names_id. "&ref=register". $map["etc"];
			$this->view->html = "html/redirect.php";
		}
	}

	function del()
	{
		$id = $this->request["m_names_id"];

		$m = new mapper_m_names();
		$m->del($id);

		$this->view->html = "html/del.php";
	}

	function create_map()
	{
		return array(
					 "m_names.m_names_kbn" => "m_names_kbn"
					,"m_names.m_names_nm.like" => "m_names_nm"
				);
	}
}
