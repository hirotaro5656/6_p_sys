<?php
$this->layout = "layout/raw.php";

header ("Pragma: no-chache"); // http 1.0
header ("Cache-Control: no-chache ;must-revalidate"); // http 1.1
header ("Expires: Mon, 1 Jan 1990 01:01:01 GMT");
header("Content-Type: application/json; charset=utf-8");
echo json_encode($this->vars["data"]);
