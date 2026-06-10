<?php

$this->layout = "layout/raw.php";

// HTTP/1.1
header("Cache-Control: public, must-revalidate, max-age=0");
header("Pragma: public");
// Date in the past
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ". gmdate("D, d M Y H:i:s"). " GMT");
header("Content-Type: application/pdf");
if ($this->vars["filename"]
		&& (
				strpos($_SERVER["HTTP_USER_AGENT"], "Sleipnir")
				|| strpos($_SERVER["HTTP_USER_AGENT"], "Android")
			)
	) {
	//Android? sleipnir+IE9 では問題があるらしい
	header("Content-Disposition: attachment". ($this->vars["filename"] ? '; filename="'. mb_convert_encoding($this->vars["filename"], "sjis-win", mb_internal_encoding()). '"' : ""));
} else {
	//通常はURLのファイル名を使ってくれるのでfilenameを付与しない
	header("Content-Disposition: attachment");
}
header("Content-Length: ". strlen($this->vars["pdf"]));
echo $this->vars["pdf"];
