<?php
class module extends _module
{
	function init()
	{
		//ここでしか使わないプルダウンたち
		//全メーカー取得
		$m = new mapper_m_client();
		$this->view->vars["m_client_list_pulldown"] = $m->client_list();

		//検索条件をリンク文字列で保持
		$this->view->vars["map"] = common::add_condition_link($this->create_map(), $this->request);
	}

	function execute()
	{
		$this->search();
	}

	function search()
	{
		$m = new mapper_t_product_stock_history();
		$this->_search($m, $this->create_map());
	}

	function create_map()
	{
		return array(
					 "m_product.m_product_client_id.num" => "m_product_client_id"
				);
	}
}
