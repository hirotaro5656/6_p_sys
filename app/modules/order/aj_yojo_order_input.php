<?php
class module extends _module
{
	function init()
	{

	}

	function aj_mail_send()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//メーカーごとに処理を分ける
		$ms = "mail_send_". $o->cid;

		$m = new mapper_t_order_yojo();
		$o = $m->{$ms}($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	function aj_division_list()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_order_yojo();
		$_d = $m->division_list($o->t_order_h_client_id);

		//JavaScriptではソート順序が保証されないので一旦入れなおす
		$d = array();
		foreach ($_d as $k => $v) {
			$t = array();
			$t["id"] = $v->m_names_id;
			$t["nm"] = $v->m_names_free_area_6. " ". $v->m_names_nm;

			$d[] = $t;
		}

		$this->view->vars["data"] = $d;
		$this->view->html = "html/json.php";
	}

	function aj_destination_list()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_order_yojo();
		$_d = $m->destination_list($o->t_order_h_client_id, $o->t_order_h_division_id);

		//JavaScriptではソート順序が保証されないので一旦入れなおす
		$d = array();
		foreach ($_d as $k => $v) {
			$t = array();
			$t["id"] = $v->m_names_id;
			$t["nm"] = $v->m_names_free_area_6. " 【". $v->m_names_nm. "】 ". $v->m_names_free_area_2. " ". $v->m_names_free_area_3;

			$d[] = $t;
		}

		$this->view->vars["data"] = $d;
		$this->view->html = "html/json.php";
	}

	function aj_destination_product()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_names();
		$o = $m->find($o->m_names_id);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
