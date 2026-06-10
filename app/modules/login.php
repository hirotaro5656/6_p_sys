<?php
/**
 * ログイン
 * 
 * ログインはここだけ。唯一の入口。
 */
class module extends _module
{
	//認証処理なのでセッションは必要だが、誰でもアクセスできてよい
	function _auth() {parent::_auth(); return true;}
	function _access() {return true;}

	function execute()
	{
		$account = $this->request["login_account"];
		$password = $this->request["login_password"];
		$redirect_to = $this->request["redirect_to"];

		if ($this->user->m_user_id) {
			//ログイン済みならシステムトップ画面へ
			//@memo ログイン済みでもログイン画面を表示すればよいこともある
			$this->view->vars["location"] = "/";
			$this->view->html = "html/redirect.php";
		} else if (strlen($account) == 0 && strlen($password) == 0) {
			//通常はログイン画面を表示
			$this->view->vars["redirect_to"] = $redirect_to;
			$this->view->html = "html/login.php";
		} else {
			//ログインをしようとしている（ID、Passがある）
			$user = auth::execute($account, $password, $this->db);
			if ($user->m_user_id) {
				//ログインできたらユーザのデータをセッションに格納して移動
				$this->user = $user;
				$this->view->vars["location"] = "/". rtrim($redirect_to, "/");
				$this->view->html = "html/redirect.php";
			} else {
				//ログインできず
				$this->view->vars["redirect_to"] = $redirect_to;
				$this->view->vars["login_account"] = $account;
				$this->view->errors[] = "ログインできませんでした。";
				$this->view->html = "html/login.php";
			}
		}
	}
}
