<?php
/**
 * ログアウト
 * 
 * セッションの削除を行い、ログアウト画面を表示する。システム唯一の出口（タイムアウトなどを除けば）。
 */
class module extends _module
{
	//認証処理なのでセッションは必要だが、誰でもアクセスできてよい
	function _auth() {parent::_auth(); return true;}
	function _access() {return true;}

	function execute()
	{
		$this->user = new stdClass();
		$_SESSION = array();
		if (isset($_COOKIE[session_name()])) {
			setcookie(session_name(), "", time() - 42000, "/");
		}
		session_destroy();
		$this->view->html = "html/logout.php";
	}
}
