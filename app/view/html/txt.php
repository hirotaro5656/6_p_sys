<?php
$this->layout = "layout/raw.php";

if (is_array($this->vars["txt"])) {
	if (!$this->vars["linefeed"]) {
		$this->vars["linefeed"] = "\r\n";
	}
	$this->vars["txt"] = implode($this->vars["linefeed"], $this->vars["txt"]);
}

if ($this->vars["to_encoding"]) {
	if (!$this->vars["from_encoding"]) {
		$this->vars["from_encoding"] = mb_internal_encoding();
	}
	//$this->vars["txt"] = mb_convert_encoding($this->vars["txt"], $this->vars["to_encoding"], $this->vars["from_encoding"]);
	header("Content-type: text/txt; charset=". $this->vars["to_encoding"]);
} else {
	header("Content-type: text/txt");
}

if (!$this->vars["filename"]) {
	$filename = explode("/", $this->moduleId);
	$filename = $filename[count($filename) - 1];
	$this->vars["filename"] = $filename. ".txt";
}

header("Pragma: no-cache");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false );	// IE
/*
header("Pragma: public");
header("Cache-Control: public, must-revalidate, max-age=0");
*/
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
header("Last-Modified: ". gmdate("D, d M Y H:i:s"). " GMT");
header("Content-Disposition: attachment; filename=". $this->vars["filename"]);
header("Content-Length: ". strlen($this->vars["txt"]));
echo $this->vars["txt"];
