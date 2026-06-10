<?php
/**
 * 
 * 共通処理(common processing)
 * 
 */
class cp
{
	//片段の枚数の計算
	static function katadan_maisu($ps, $cut_su, $core_su, $sekiso_su)
	{
		//カット数が未設定の場合は計算しない
		$katadan_maisu = 0;
		if ((int)$cut_su) {
			$katadan_maisu = round(((int)$ps / (int)$cut_su) * (int)$core_su * (int)$sekiso_su);
		}
		return $katadan_maisu;
	}

	//積層ブロック数の計算
	static function sekiso_block_su($katadan_maisu, $sekiso_su)
	{
		//積層数が未設定の場合は計算しない
		$sekiso_block_su = 0;
		if ((int)$sekiso_su) {
			$sekiso_block_su = ceil((int)$katadan_maisu / (int)$sekiso_su);
		}
		return $sekiso_block_su;
	}

	//カット数の計算
	static function cut_core_su($ps, $core_su)
	{
		//カット数
		$cut_core_su = (int)$ps * (int)$core_su;
		return $cut_core_su;
	}

	//へーベー数の計算
	static function hebe_calc($size, $sekiso_su, $mai_su)
	{
		//A485と来る予定。485と来てもOK
		$_size = ((int)(str_replace("B", "", str_replace("A", "", $size)))) / 1000;

		//枚数が0の場合は1に変換
		$_sekiso_su = ((int)$sekiso_su) ? (int)$sekiso_su : 1;

		//縦 × 横 × 枚数をそのまま返す
		return 1.1 * $_size * $_sekiso_su * $mai_su;
	}

	//資材在庫に変更があった場合の処理
	static function register_materials_stock_history($stock_id, $stock_kbn, $quantity, $note)
	{
		if ($stock_kbn == constant::$stock_kbn["nyuka"]) {
			$fugo = "+";
		} else {
			$fugo = "-";
		}

		//総在庫数を変更
		$q = "
			update m_materials_stock
			   set m_materials_stock_total_quantity = m_materials_stock_total_quantity ". $fugo. " ". $quantity. "
			 where m_materials_stock_id = ". $stock_id;
		app::$db->query($q);

		//在庫履歴を登録
		$columns = array();
		$columns["t_materials_stock_history_stock_kbn"] = "'". addslashes($stock_kbn). "'";
		$columns["t_materials_stock_history_stock_id"] = "'". addslashes($stock_id). "'";
		$columns["t_materials_stock_history_quantity"] = "'". addslashes($quantity). "'";
		$columns["t_materials_stock_history_note"] = "'". addslashes($note). "'";
		$columns["t_materials_stock_history_rdatetime"] = "now()";

		$q = "
				insert into t_materials_stock_history (". implode(", ", array_keys($columns)). ") values (". implode(", ", $columns). ")";
		app::$db->query($q);
	}

	//PDFの桁数合わせ用に左にスペースを付け加える
	static function pdf_lpad($s, $n)
	{
		//PDFのスペースはちょっと特殊なので
		$r = str_pad($s, $n, " ", STR_PAD_LEFT);
//		$r = str_replace(" ", "  ", $r);

		return $r;
	}

	//何かのメールを送る
	static function admin_mail($subject, $body, $fns)
	{
		//メールを送信する為の準備
		require_once(__DIR__. "/php_mailer.php");
		$p = new php_mailer();
		$phpmailer = $p->init();

		//送信元表記名
		$phpmailer->FromName = "システム自動送信";

		//to
		$phpmailer->addAddress("uesugi@perch.co.jp");

		//件名
		$phpmailer->Subject = "【システムより送信】". $subject;

		//本文
		$phpmailer->Body = "システムより送信\n\n". $body;

		//ファイル添付
		foreach ((array)$fns as $k => $v) {
			$phpmailer->addAttachment($v);
		}

		//ファイルがあった時のみ送信する
		if (count($fns)) {
			//送信実行
			if($phpmailer->send()) {
				//成功
			} else {
				//失敗
			}
		}
	}
}
