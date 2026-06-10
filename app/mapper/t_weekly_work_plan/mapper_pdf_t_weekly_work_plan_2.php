<?php
class mapper_pdf_t_weekly_work_plan_2 extends _mapper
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
		$pdf_fn = "weekly_work_plan_2_". date("YmdHis"). ".pdf";

		$wkhtmltopdfOption = " --page-size A4 --disable-smart-shrinking --print-media-type --margin-top 10 --margin-right 0 --margin-bottom 0 --margin-left 0 --orientation landscape";
		$cmd = app::$appDir. "/models/wkhtmlt/wkhtmltopdf-0.12.6". $wkhtmltopdfOption. " ". $f. " ". $this->tmp_dn. $pdf_fn. " 2>&1";
		exec($cmd, $r, $e);

		$this->dl_file_nm = $this->tmp_dn. $pdf_fn;
	}

	function p_html($o)
	{
		$view = new view();
		$view->layout = "layout/raw.php";
		$view->html = $this->templateDir. $this->templateSubDir. "weekly_work_plan_2.php";

		//休日データ
		$view->vars["holiday_data"] = $this->holiday_data;

		//休日マーク
		$view->vars["holiday_img"] = base64_encode(file_get_contents(__DIR__. "/../../view/html/assets/img/holiday.png"));

		//週間作業予定
		$view->vars["sakusei_data"] = $this->sakusei_data;

		//各作業ごとの合計数量
		$view->vars["list_katadan"] = $this->list_katadan;
		$view->vars["list_sekiso"] = $this->list_sekiso;
		$view->vars["list_cut"] = $this->list_cut;

		//選択された日付の日曜日～土曜日を取得
		$view->vars["start_date"] = $this->start_date;
		$view->vars["end_date"] = $this->end_date;

		//ヘッダー情報をセット
		$view->vars["m"] = $this->m;

		//週間作業予定作成元データ
		$view->vars["list_sagyo"] = $this->list_sagyo;

		//作業実績をセット
		$view->vars["jisseki_data"] = $this->jisseki_data;

		$tmp_fn = uniqid(rand()). ".html";

		//実ファイル作成
		$html = $view->execute();
		file_put_contents($this->tmp_dn. $tmp_fn, $html);
//echo($html);die;

		return $this->tmp_dn. $tmp_fn;
	}
}
