<?php
class module extends _module
{
	function execute()
	{
		$this->index();
	}

	function index()
	{
		$default_page = "/order/yojo_order_input";

		$this->view->vars["location"] = $default_page;
		$this->view->html = "html/redirect.php";

//		$this->view->html = $this->templateDir.  "/index.php";
	}
}
