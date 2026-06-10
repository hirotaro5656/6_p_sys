<?php
class module extends _module
{
	function execute()
	{
		$this->input();
	}

	function input()
	{
		$id = $this->user->m_user_id;

		$m = new mapper_m_user();
		$o = $m->find($id);

		//messages
		$messages = array();
		if ($this->request["ref"] == "register"
					|| $this->request["ref"] == "changepassword") {
			$messages[] = "登録しました。";
		}

		//response
		$this->view->messages = $messages;
		$this->view->vars["m"] = $o;
		$this->view->html = $this->templateDir . "/input.php";
	}

	function changepassword()
	{
		$id = $this->user->m_user_id;

		$m = new mapper_m_user();
		$o = $m->find($id);

		$errors = array();
		if (strlen($this->request["current_password"]) == 0) {
			$errors[] = "現在のパスワードを入力してください。";
		} elseif ($this->request["current_password"] != $o->m_user_password) {
			$errors[] = "現在のパスワードが正しくありません。";
		} elseif (strlen($this->request["new_password"]) == 0) {
			$errors[] = "新しいパスワードを入力してください。";
//		} elseif (strlen($this->request["new_password"]) < 8) {
//			$errors[] = "新しいパスワードは8文字以上を入力してください。";
		} elseif ($this->request["verify_password"] != $this->request["new_password"]) {
			$errors[] = "新しいパスワード（確認）が正しくありません。";
		}

		if (!$errors) {
			$o->m_user_password = $this->request["new_password"];
			$m->register($o);
		}

		//response
		if ($errors) {
			$this->view->errors = $errors;
			$this->view->html = $this->templateDir . "/input.php";
		} else {
			$this->view->vars["location"] = $this->moduleId . "?a=input&ref=register";
			$this->view->html = "html/redirect.php";
		}
	}
}
