<?php
class module extends _module
{
	function init()
	{

	}

	function aj_period_plan_input()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		$m = new mapper_t_period_plan();
		$o = $m->change_info($o);

		$this->view->vars["data"] = $o;
		$this->view->html = "html/json.php";
	}
}
