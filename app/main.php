<?php
//いろいろ読み込む
$app_start_time = microtime(true);
$d = __DIR__;
require $d. "/config/config.php";
require $d. "/core/app.php";
require $d. "/core/constant.php";
require $d. "/core/db.php";
require $d. "/core/_mapper.php";
require $d. "/core/_module.php";
require $d. "/core/access.php";
require $d. "/core/html.php";
require $d. "/core/view.php";
require $d. "/core/log.php";
app::main();
