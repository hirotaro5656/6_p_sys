<?php

error_reporting(E_ALL & ~E_NOTICE);
ini_set("display_errors", 1);
date_default_timezone_set("Asia/Tokyo");
mb_language("uni");
mb_internal_encoding("UTF-8");
session_name("ryomao_t");

define("cns_db_dns", "mysql:host=127.0.0.1;dbname=test;charset=utf8mb4");
define("cns_db_user", "root");
define("cns_db_pwd", "");

define("cns_smtp_host", "smtp.perch.co.jp");
define("cns_smtp_user", "uesugi@perch.co.jp");
define("cns_smtp_pwd", "Uesugi0071");

//稼働環境(必須)
define("cns_system_setting", "test");
//ログ置場
define("cns_log_path", "/tmp");
//PDF置場
define("cns_pdf_path", "/tmp");
define("cns_yojo_pdf_path", "/tmp");
//phpエラー出力先
ini_set("error_log", cns_log_path. "/". date("Ymd-H"). "_php_error.log");
