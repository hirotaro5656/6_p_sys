<?php
class module extends _module
{
	function init()
	{

	}

	function aj_shipping_kakutei()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//トランザクション開始
		$this->db->exec("begin");

		$m = new mapper_stock_shipping();
		$o = $m->shipping_kakutei($o);

		if (count($o->errors)) {
			$this->db->exec("rollback");
		} else {
			$this->db->exec("commit");
		}

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
