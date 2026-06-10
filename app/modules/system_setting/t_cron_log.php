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
		//初期値を設定
		$_t_cron_log_kekka = array_flip(constant::$t_cron_log_kekka);
//		$this->request["t_cron_log_kekka"] = $_t_cron_log_kekka["失敗"];
		$this->request["t_cron_log_rdate"] = date("Y-m-d");
		$this->search();
//		$this->view->html = $this->templateDir. "/search.php";
	}

	function search()
	{
		$m = new mapper_t_cron_log();
		$this->_search($m, $this->create_map());
	}

	function detail()
	{
		//input
		$id = $this->request["t_cron_log_id"];

		$m = new mapper_t_cron_log();
		$o = $m->find($id);

		//response
		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir. "/detail.php";
	}

	function create_map()
	{
		return array(
					 "t_cron_log.t_cron_log_kbn" => "t_cron_log_kbn"
					,"t_cron_log.t_cron_log_kekka" => "t_cron_log_kekka"
					,"t_cron_log.t_cron_log_rdate" => "t_cron_log_rdate"
				);
	}
}
