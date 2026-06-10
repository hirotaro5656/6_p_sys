<?php
class _module
{
	var $moduleId;
	var $request = array();
	var $db;
	var $user;
	var $access;
	var $view;
	var $messages = array();
	var $templateDir;

	function __construct()
	{
		$this->request = app::$request;
		$this->db = app::$db;
		$this->access = app::$access;
		$this->view = app::$view;
		$this->moduleId = app::$moduleId;
		$this->templateDir = "html". app::$moduleId;
	}

	function init()
	{
		
	}

	function _auth()
	{
		//基本は誰だかわからないなら通さない
		
		//認証機能を使うつもりならセッション必要
		//認証を通ることでユーザのデータがセッションに保持される
		//ユーザの情報があれば認証済み、なければ認証されていない
		session_start();
		if (isset($_SESSION["user"]) && is_a($_SESSION["user"], "stdClass")) {
			$this->user = $_SESSION["user"];
			return true;
		} else {
			return false;
		}
	}

	/**
	 * アクセス制御
	 * デフォルトは
	 * 		メニューに存在して
	 * 		アクセス制限しない設定になっているか　私は許可されているか　管理者（ID=1）
	 * 個別にアクセス許可が作ってあればそちらに従う
	 * 		特定のログインIDの人だけ通すとか、特定のIPは通すとか
	 * 		誰が来たかは知りたいけど、基本は通すとか、
	 * 		ログインしていなくても見せたいとか
	 */
	function _access()
	{
		$r = $this->access->setAro($this->user->m_user_id)
					->setAco($this->moduleId)
					->execute();
		return $r;
	}

	function _preExecute()
	{
		
	}

	function _execute()
	{
		$action = $this->request["a"];

		//@todo 呼べるのは action_* の名前のメソッドだけにする
		if (method_exists($this, "action_". $action)) {
			$action = "action_".$action;
		} else if (!method_exists($this, $action)) {
			$action = "execute";
		} else if (method_exists(__CLASS__, $action)) {
			$action = "execute";
		} else {
			//子が持っていて、親にない method → 実行可能
		}
		$this->$action();
	}

	function execute()
	{
		// デフォルトのアクション
	}

	function _postExecute()
	{
		$menu = app::$access->getAcos();
		$this->view->vars["module_title"] = $menu[$this->moduleId]->m_authority_name;

		//ちょっといいかげんだが、session_start()していたら保持されるし、session_start()していなかったり、session_destroy()されていたら捨てられるだけ
		$_SESSION["user"] = $this->user;

		if ((int)$this->request["limit"] <= 0) {
			$this->request["limit"] = 50;
		}

		//検索フォームの再現等、入力値を見るときに使う(moduleで加工や補正をしたrequestになる)
		$this->view->request = $this->request;
	}

	function _finalize()
	{
		
	}

	/**
	 * 検索機能雛形
	 * 
	 * 予約語＠リクエストのキー: limit, offset, order
	 * 
	 */
	function _search($m, $map = array())
	{
		//検索条件を作る
		$condition = array();

		//並び順の準備
		$this->request["sort"] = (int)$this->request["sort"];

		//リクエストにorderがいた場合
		if (array_key_exists("order", $this->request)) {
			$this->request["order"] = (int)$this->request["order"];
			if ($this->request["link"]) {
				//一覧のリンクとかはこちら
				if ($this->request["order"] != $this->request["sort"]) {
					$this->request["sort"] = $this->request["order"];
				} else {
					$this->request["sort"] = (-1) * $this->request["order"];
				}
			}
		}

		//ヘッダー項目のソートかページャーのソートか分からなくなるのでクリアする
		$this->request["link"] = "";

		$map["limit"] = "limit";
		$map["offset"] = "offset";
//		$map["order"] = "order";
		$map["order"] = "sort";
		foreach ($map as $k => $v) {
			$condition[$k] = $this->request[$v];
		}
		//検索
		$r = $m->search($condition);

		$this->view->vars["list"] = $r;
		$this->view->vars["m"] = $m;
		$this->view->html = $this->templateDir. "/search.php";
	}
}
