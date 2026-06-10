<?php

$this->layout = "layout/raw.php";

// HTTP/1.1
header("Cache-Control: public, must-revalidate, max-age=0");
header("Pragma: public");
// Date in the past
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ". gmdate("D, d M Y H:i:s"). " GMT");
header("Content-Type: application/pdf");
header("Content-Disposition: attachment". ($this->vars["filename"] ? '; filename="'. mb_convert_encoding($this->vars["filename"], "sjis-win", mb_internal_encoding()). '"' : ""));
header("Content-Length: ". strlen($this->vars["pdf"]));
readfile($this->vars["pdf"]);
