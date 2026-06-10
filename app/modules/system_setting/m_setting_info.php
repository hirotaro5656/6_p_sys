<?php
class module extends _module
{
	function init()
	{
	}

	function execute()
	{
		$this->search();
	}

	function search()
	{
		//検索条件なんて無いけど検索
		$m = new mapper_m_setting_info;
		$this->_search($m, array());
		$this->view->html = $this->templateDir. "/input.php";
	}

	function register()
	{
		//input
		$m_setting_info_id = $this->request["m_setting_info_id"];
		$m_setting_info_value = $this->request["m_setting_info_value"];
		$m_setting_info_memo = $this->request["m_setting_info_memo"];

		//入力した値を元に戻すための準備
		for ($i = 0; $i < count($m_setting_info_id); $i++) {
			$_setting = new stdClass;
			$_setting->m_setting_info_id = $m_setting_info_id[$i];
			$_setting->m_setting_info_value = $m_setting_info_value[$i];
			$_setting->m_setting_info_memo = $m_setting_info_memo[$i];
			$setting[] = $_setting;
		}

		$m = new mapper_m_setting_info();
		$errors = array();
		if ($m->verify($m_setting_info_value)) {
			$m->setting_update($m_setting_info_id, $m_setting_info_value);
		}
		$errors = $m->errors;

		//response
		if ($errors) {
			$this->view->errors = $errors;
		} else {
			$this->view->messages = $m->messages;
		}
		$this->view->vars["list"] = $setting;
		$this->view->html = $this->templateDir. "/input.php";
	}
}
