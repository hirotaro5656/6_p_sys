<?php

error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors", 1);
date_default_timezone_set("Asia/Tokyo");
mb_language("uni");
mb_internal_encoding("UTF-8");
session_name("ryomao_d");

define("cns_db_dns", "mysql:host=localhost;dbname=dev_p_sys;charset=utf8mb4");
define("cns_db_user", "root");
define("cns_db_pwd", "");

define("cns_smtp_host", "smtp.perch.co.jp");
define("cns_smtp_user", "uesugi@perch.co.jp");
define("cns_smtp_pwd", "Uesugi0071");

//稼働環境(必須)
define("cns_system_setting", "develop");
//ログ置場
define("cns_log_path", "/home/p-sys/tmp/log");
//PDF置場
define("cns_pdf_path", "/home/p-sys/tmp/pdf");
define("cns_yojo_pdf_path", "/home/p-sys/tmp/yojo_pdf");
//phpエラー出力先
ini_set("error_log", cns_log_path. "/". date("Ymd-H"). "_php_error.log");
