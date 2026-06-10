<?php
$pwd = __DIR__;
if ($pwd == "/home/perch-sys/public_html/app/config") {
	//本番環境
	require $pwd. "/release.php";

} elseif ($pwd == "/test/app/config") {
	//テスト環境
	require $pwd. "/test.php";

} elseif (DIRECTORY_SEPARATOR != "\\") {
	//開発環境
	require $pwd. "/develop.php";

} else {
	echo "設定ファイルが読み込まれていません。";
	exit();
}
