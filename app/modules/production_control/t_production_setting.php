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
		$this->product_setting();
	}

	function product_setting()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//画面表示用のプルダウンたち
		$m = new mapper_m_client();
		$this->view->vars["m_client_list_pulldown"] = $m->client_list();

		$m = new mapper_m_product();
		$this->view->vars["m_product_list_pulldown"] = $m->product_abbreviation_list($o->m_client_id);

		//設定データ
		$m = new mapper_t_production_setting();
		$this->view->vars["m"] = $m->product_find($o->m_product_id);

		//商品規格設定データ
		$m = new mapper_m_product_standard();
		$this->view->vars["group"] = $m->find($this->view->vars["m"]->m_product_product_standard_id);

		$this->view->html = $this->templateDir. "/product_setting.php";
	}

	function product_standard()
	{
		//入力項目
		$o = new stdClass;
		foreach ($this->request as $k => $v) {
			$o->{$k} = $v;
		}

		//画面表示用のプルダウンたち
		$m = new mapper_m_product_standard();
		$this->view->vars["m_product_standard_pulldown"] = $m->standard_list();

		//商品規格に所属する商品リスト
		$m = new mapper_t_production_setting();
		$this->view->vars["standard_list"] = $m->standard_list($o->m_product_standard_id);

		//商品規格設定データ
		$m = new mapper_m_product_standard();
		$this->view->vars["m"] = $m->find($o->m_product_standard_id);

		//制作上限データ
		$m = new mapper_t_production_day_limit();
		$c = array();
		$c["t_production_day_limit.t_production_day_limit_status.num"] = 1;
		$c["t_production_day_limit.t_production_day_limit_product_standard_id.num"] = (int)$o->m_product_standard_id;
		$this->view->vars["list"] = $m->search($c);

		$this->view->html = $this->templateDir. "/product_standard.php";
	}

	function create_map()
	{
		return array();
	}
}
