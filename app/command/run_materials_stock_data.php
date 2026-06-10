<?php
set_time_limit(0);

$d = dirname(__FILE__). "/..";
require $d. "/config/config.php";
require $d. "/core/app.php";
require $d. "/core/constant.php";
require $d. "/core/db.php";
require $d. "/core/_module.php";
require $d. "/core/log.php";
require $d. "/models/common.php";
require $d. "/models/cp.php";
require $d. "/core/_mapper.php";

//処理ファイルを読み込む
foreach (glob(dirname(__FILE__). "/run_materials_stock_data/{*.php}", GLOB_BRACE) as $f) {
	require $f;
}

class module extends _module
{
	function execute()
	{
		$err_msg = array();

		//appを読み込んでいるだけなので独自でセット
		app::$appDir = __DIR__. "/..";

		//DB接続
		app::$db = new db(cns_db_dns, cns_db_user, cns_db_pwd, array(PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ));

		$run_datas = array(
//								 1,			//外箱の注文処理
//								 2,			//外箱の注文漏れ処理
							);

		foreach ($run_datas as $v) {
			$model = "run_data_". $v;
			$m = new $model();
			$m->run_data();
		}

		//エラーメッセージ
		$err_msg = (array)$m->err_msg;
	}
}

//処理実行
$module = new module();
$action = "execute";
if(method_exists($module, $action)){
	echo date("Y/m/d H:i:s")." start<br>";
	$module->$action();
	echo date("Y/m/d H:i:s")." end<br>";
} else {
	exit();
}
