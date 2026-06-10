<?php
$this->layout = "layout/raw.php";

//ファイルフルパス
$n = $this->vars["n"];

//ファイル名
$_fn = explode("/", $n);
$_cnt = count($_fn) - 1;

//ファイルタイプ
$ct = $this->vars["ct"];

header("Content-Language: ja");
header("Pragma: public");
header("Expires: 0");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Content-Type: {$ct}; charset=Shift_JIS");
header("Content-Disposition:attachment; filename={$_fn[$_cnt]}");
readfile($n);
