<?php
class mapper_pdf_t_period_plan_1 extends _mapper
{
	var $dl_file_nm;
	var $templateDir;
	var $templateSubDir = "/pdf/";

	function __construct()
	{
		parent::__construct();
		$this->tmp_dn = cns_pdf_path. "/";
	}

	function output($o)
	{
		//最初に権限のゆるい作業フォルダを作ってしまう
		common::create_exists_dir($this->tmp_dn);

		$p = array();
		$p[] = $this->p_html($o);

		$this->create_pdf($p);

		//ここでエラーはないと思う。
		return true;
	}

	function create_pdf($p)
	{
		$f = implode(" ", $p);
		$pdf_fn = "period_plan_1_". date("YmdHis"). ".pdf";

		$wkhtmltopdfOption = " --page-size A3 --disable-smart-shrinking --print-media-type --margin-top 10 --margin-right 0 --margin-bottom 0 --margin-left 0";
		$cmd = app::$appDir. "/models/wkhtmlt/wkhtmltopdf-0.12.6". $wkhtmltopdfOption. " ". $f. " ". $this->tmp_dn. $pdf_fn. " 2>&1";
		exec($cmd, $r, $e);

		$this->dl_file_nm = $this->tmp_dn. $pdf_fn;
	}

	function p_html($o)
	{
		$view = new view();
		$view->layout = "layout/raw.php";
		$view->html = $this->templateDir. $this->templateSubDir. "period_plan_1.php";

		//週間作業予定データ
		$view->vars["list"] = $this->list;

		$tmp_fn = uniqid(rand()). ".html";

		//実ファイル作成
		$html = $view->execute();
		file_put_contents($this->tmp_dn. $tmp_fn, $html);
//echo($html);die;

		return $this->tmp_dn. $tmp_fn;
	}


	function verify($o)
	{
		if ($o->nengetsu == "") {
			$this->errors[] = "年月を入力してください。";
		}
		return !$this->errors;
	}

}
