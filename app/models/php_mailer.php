<?php
use PHPMailer\PHPMailer\PHPMailer;

class php_mailer
{
	//送信の準備
	static function init()
	{
		require_once "PHPMailer/src/Exception.php";
		require_once "PHPMailer/src/PHPMailer.php";
		require_once "PHPMailer/src/SMTP.php";
		require_once "PHPMailer/language/phpmailer.lang-ja.php";

		$phpmailer = new PHPMailer();

		$phpmailer->isSMTP();
		$phpmailer->SMTPAuth = true;
		$phpmailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
		$phpmailer->Port = 587;
		$phpmailer->SMTPDebug = 0;
		$phpmailer->CharSet = "utf-8";

		//SSL証明書の関係で設定
		$phpmailer->SMTPOptions = array(
										"ssl" => array(
           												"verify_peer" => false
           											   ,"verify_peer_name" => false
           												)
										);

		//送信元を変更したい場合は呼び出しもとで変更する
		//理由はよくわからないがsmtpのユーザーとリターンパス・差出人のメールアドレスが同一でないと送れない。
		$phpmailer->Host       = cns_smtp_host;
		$phpmailer->Username   = cns_smtp_user;
		$phpmailer->Password   = cns_smtp_pwd;

		//Return-Pathの設定
		$phpmailer->Sender = cns_smtp_user;
		//差出人メールアドレス
		$phpmailer->From = cns_smtp_user;

		//デバッグモード
//		$phpmailer->SMTPDebug = 4;

		return $phpmailer;
	}
}
