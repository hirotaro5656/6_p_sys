<?php
class mapper_t_order_yojo_pdf extends _mapper
{
	function __construct()
	{
		parent::__construct();

		//PDFを作成する為の準備
		require_once(__DIR__. "/../models/tcpdf/tcpdf.php");
		require_once(__DIR__. "/../models/fpdi/autoload.php");
	}

	function add_re_pdf($o, $re_fn)
	{
		$pdf = new setasign\Fpdi\Tcpdf\Fpdi();

		$pdf->SetMargins(0, 0, 0);			//マージン無効
		$pdf->SetAutoPageBreak(false);		//自動改ページ無効
		$pdf->setPrintHeader(false);		//ヘッダー無効
		$pdf->setPrintFooter(false);		//フッター無効

		//共有の注文書を指定
		$pdf->setSourceFile($re_fn);		//使用するファイルを選択
		$pdf->AddPage("L");					//横向き
		$page = $pdf->importPage(1);
		$pdf->useTemplate($page);

		//発注担当に追記
		$pdf->SetFont("ipag", "", 18);
		$pdf->Text(278, 73, "様");

		//発注先に追記
		$pdf->SetFont("ipag", "", 18);
		$pdf->Text(114, 40, "＝＝");
		$pdf->Text(114, 49, "＝＝");

		//ReFax用の文字を追記
		$pdf->SetFont("ipag", "", 18);

		//納品日
		$d = "";
		foreach ($o->t_order_d_kibo_noki_date as $k => $v) {
			if (strlen($v)) {
				$_d = new DateTime($v);
				$d .= $_d->format("m/d"). " ";
			}
		}

		$pdf->Text(37, 143, "ご注文いただきありがとうございます。");
		$pdf->Text(38, 150, $d. "納品にてお手配いたしました。");

		$pdf->Output($re_fn, "F");

		ob_end_clean();
	}
}
