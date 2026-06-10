<?php
class module extends _module
{
	function _auth() {return true;}
	function _access() {return true;}

	function execute()
	{
		//キャッシュさせたい
		$expires = 36000;
		header("Last-Modified: Fri Jan 01 2010 00:00:00 GMT");
		header("Expires: ". gmdate("D, d M Y H:i:s T", time() + $expires));
		header("Cache-Control: private, max-age=". $expires);
		header("Pragma: ");
		//Content-Type: viewにおまかせ

		$this->view->layout = "layout/raw.php";
		$this->view->html = $this->templateDir. "/". implode("/", app::$args);
	}
}
