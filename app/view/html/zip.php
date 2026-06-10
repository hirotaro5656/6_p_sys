<?php
	$this->layout = "layout/raw.php";
	header("Content-Language: ja");
	header("Pragma: public");
	header("Expires: 0");
	header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
	header("Content-Type: application/x-zip-compressed; charset=Shift_JIS");
	header("Content-Disposition:attachment; filename={$this->vars["dlfilename"]}.zip");
	readfile($this->vars["filepath"]."/".$this->vars["zipfilename"]);