<?php
class module extends _module
{
	function init()
	{

	}

	function aj_change_status()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_weekly_work_plan();
		$o = $m->change_status($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
