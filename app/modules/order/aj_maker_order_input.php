<?php
class module extends _module
{
	function init()
	{

	}

	function aj_product_nm_list()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_product();
		$_d = $m->product_nm_list($o->t_order_h_client_id);

		//JavaScriptではソート順序が保証されないので一旦入れなおす
		$d = array();
		foreach ($_d as $k => $v) {
			$t = array();
			$t["id"] = $k;
			$t["nm"] = $v;

			$d[] = $t;
		}

		$this->view->vars["data"] = $d;
		$this->view->html = "html/json.php";
	}

	function aj_product_abbreviation_list()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_product();
		$_d = $m->product_abbreviation_list($o->t_order_h_client_id);

		//JavaScriptではソート順序が保証されないので一旦入れなおす
		$d = array();
		foreach ($_d as $k => $v) {
			$t = array();
			$t["id"] = $k;
			$t["nm"] = $v;

			$d[] = $t;
		}

		$this->view->vars["data"] = $d;
		$this->view->html = "html/json.php";
	}

	function aj_ps_cs_change()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_m_product();
		$o = $m->find($o->m_product_id);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	function aj_order_h_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_order();
		$o = $m->change_order_h($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}

	function aj_noki_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//会社休日データ
		$holiday = array();
		$m = new mapper_m_holiday_calendar();
		$holiday = $m->holiday_list(2, date("Y", strtotime($o->t_order_d_kibo_noki_date)));

		//まぁ20回ループすればきっと大丈夫だろう
		for ($i = 0; $i < 20; $i++) {
			$d = 7 + $i;
			$o->t_order_d_seisan_shuryo_date = date("Y-m-d", strtotime("-". $d. " day", strtotime($o->t_order_d_kibo_noki_date)));

			if (!in_array($o->t_order_d_seisan_shuryo_date, $holiday)) {
				//生産予定日が休日でなければ処理を抜ける
				break;
			}
		}

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
