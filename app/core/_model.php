<?php
class _model
{
	var $db;
	var $messages = array();

	//あくまでも例
	function __construct()
	{
		$this->db = app::$db;
	}
}
