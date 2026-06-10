<?php
$this->layout = "layout/raw.php";

header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ". gmdate("D, d M Y H:i:s"). " GMT");
header("Cache-Control: public, must-revalidate, max-age=0");
header('Content-type: application/pdf');
header("Content-Length: ". filesize($this->vars["n"]));

readfile($this->vars["n"]);
