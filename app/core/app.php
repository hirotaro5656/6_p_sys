<?php
/**
 * the App
 *
 * インスタンス化しない方式で実装
 * 「URI解析（パラメータ解析）→モジュール決定→読み込み→実行→レスポンス」が仕事
 */
class app
{
	static $appDir;
	static $baseUrl;
	static $moduleId;
	static $args = array();

	static $db;
	static $request;
	static $view;
	static $user;
	static $access;
	static $module;

	static function main()
	{
		self::$appDir = __DIR__. "/..";
		spl_autoload_register("app::loadMapper");
		spl_autoload_register("app::loadModel");
		spl_autoload_register("app::loadCore");

		//log
		self::log();

		//エントリポイント index.php のディレクトリにあたるURL（最後にスラッシュはつかない）
		//self::$baseUrl = rtrim(pathinfo($_SERVER["SCRIPT_NAME"], PATHINFO_DIRNAME), "/");
		self::$baseUrl = $_SERVER["SCRIPT_NAME"];
		self::$request = $_REQUEST;

		//path 前後の余分なところを除去（不要な階層、クエリ文字列）
		if (isset($_SERVER["REQUEST_URI"])) {
			$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
			$path = substr($path, strlen(self::$baseUrl));
		} elseif (isset($GLOBALS["argv"])) {
			$path = $GLOBALS["argv"][1];
		}

		if (self::loadModule($path)) {
			self::$db = new db(cns_db_dns, cns_db_user, cns_db_pwd, array(PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ)); //, PDO::ATTR_ORACLE_NULLS => PDO::NULL_TO_STRING
			self::$access = new access();
			//self::$user = new stdClass(); //みたいにしたいけど
			self::$view = new view();
			self::$module = new module();
			self::$module->init();
			if (self::$module->_auth()) {
				if (self::$module->_access()) {
					self::$module->_preExecute();
					self::$module->_execute();
					self::$module->_postExecute();
				} else {
					self::$view->html = "html/forbidden.php";
				}
			} else {
				$p = substr($_SERVER["REQUEST_URI"], strlen(self::$baseUrl));
				if ($p && $p != "/") {
					$q = "?redirect_to=". urlencode($p);
				}
				self::$view->vars["location"] = "/login". $q;
				self::$view->html = "html/redirect.php";
			}
			self::$module->_finalize();
			self::$view->user = self::$module->user; //@todo 廃止予定
			echo self::$view->execute();
		}
	}

	static function loadModule($x)
	{
		$d = self::$appDir. "/modules";
		$paths = array();
		if (trim($x, "/")) {
			$paths = explode("/", trim($x, "/"));
		}
		$args = array();
		$id = null;
		do {
			$id = "/". implode("/", array_merge($paths, array("index")));
			if (is_file($d. $id. ".php")) {
				break;
			}
			$id = "/". implode("/", $paths);
			if (is_file($d. $id. ".php")) {
				break;
			}
			$id = null;
			array_unshift($args, array_pop($paths));
		} while ($paths);
		if (is_null($id)) {
			if (is_file($d. "/index.php")) {
				$id = "/index";
			}
		}

		if ($id) {
			self::$moduleId = $id;
			self::$args = $args;
			include $d. $id. ".php";
			return true;
		} else {
			return false;
		}
	}

	//autoload
	static function loadModel($n)
	{
		$p = app::$appDir. "/models";
		if (is_file($p. "/". $n. ".php")) {
			require $p. "/". $n. ".php";
		} else {
			$f = str_replace("_", "/", $n). ".php";
			if (is_file($p. "/". $f)) {
				require $p. "/". $f;
			}
		}
	}
	static function loadMapper($n)
	{
		$p = app::$appDir. "/mapper";
		if (is_file($p. "/". $n. ".php")) {
			require $p. "/". $n. ".php";
		} else {
			$f = str_replace("_", "/", $n). ".php";
			if (is_file($p. "/". $f)) {
				require $p. "/". $f;
			}
		}
	}
	static function loadCore($n)
	{
		$p = app::$appDir. "/core";
		if (is_file($p. "/". $n. ".php")) {
			require $p. "/". $n. ".php";
		} else {
			$f = str_replace("_", "/", $n). ".php";
			if (is_file($p. "/". $f)) {
				require $p. "/". $f;
			}
		}
	}
	static function log()
	{
		$reqest_log  = "/* Request----------------------------------------------------------------------------------------------------*/\n";
		$reqest_log .= var_export($_REQUEST, 1). "\n\n";

		if (count($_REQUEST)) {
			log::w($reqest_log, date("Ymd-H"). ".sql");
		}
	}
}
