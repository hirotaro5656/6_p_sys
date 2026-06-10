<?php


//
//
//	$atai = array();
//	$atai[] = 9678;
//	$atai[] = 2011;
//	$atai[] = 43027;
//	$atai[] = 2862;
//	$atai[] = 2908;
//	$atai[] = 29400;
//	$atai[] = 38350;
//	$atai[] = 17233;
//
////echo "value=="; var_dump( floor((989840)/1000)*1000 ); echo "<br><br>";
//
//
////////echo "value=="; var_dump( sprintf('%03d', 1) ); echo "<br><br>";
////////echo "value=="; var_dump( str_pad(1, 3, 0, STR_PAD_RIGHT) ); echo "<br><br>";
//
//
//	foreach ($atai as $k => $v) {
//		adjust_num($v);
////////		//桁数取得
////////		$aaa = (ceil(log10($v)) -1);
////////echo "value=="; var_dump( ($aaa) ); echo "<br><br>";
////////
////////$ccc = str_pad(1, $aaa, 0, STR_PAD_RIGHT);
////////echo "value=="; var_dump( ($ccc) ); echo "<br><br>";
////////
////////
////////		$bbb = floor(($v)/$ccc)*$ccc;
////////		echo "value=="; var_dump( $bbb ); echo "<br><br>";
////////		
////////								
//////////	echo "value=="; var_dump( $aaa ); echo "<br><br>";
////////	
//	}
//
////echo "value=="; var_dump( $atai ); echo "<br><br>";
//
//
//	//主に合計数に使用
//	//数字を調整する
//	function adjust_num($num)
//	{
//			//桁数取得
//			$keta_su = ceil(log10($num));
//
//			//1つ下の桁数で割って小数点にして、切り捨てた後にかけて元に戻す
//			//4桁の場合100、5桁の場合1000
//			$kirisute = str_pad(1, ($keta_su - 1), 0, STR_PAD_RIGHT);
//
////			//切り捨て四捨五入の準備1
//			$_n = (floor($num / $kirisute) * $kirisute);
//
////			//四捨五入の準備2
//			$tasikomi = str_pad(4, ($keta_su - 1), 0, STR_PAD_RIGHT);
//
////			$_n = $_n + $tasikomi;
//
//
//$aaa =  $num + $tasikomi;
//
//$bbb = substr( $_n,0,2);
//
//
//echo "value=="; var_dump( round($bbb,-1) ); echo "<br><br>";
//
//	echo "value=="; var_dump( round($aaa, -2)); echo "<br><br>";
	
//echo "value=="; var_dump( round($_n, -4) ); echo "<br><br>";





//一旦1000で割って小数点にして、切り捨てた後に1000をかけて元に戻しています。

////$bbb = (floor($num / $divide) * $divide);

//$ccc = str_pad(1, $keta_su, 0, STR_PAD_RIGHT);
//echo "value=="; var_dump( $_n ); echo "<br><br>";

//
//	$ccc = str_pad(1, $keta_su, 0, STR_PAD_RIGHT);
//	echo "value=="; var_dump( ($ccc) ); echo "<br><br>";
//
//
//			$bbb = floor(($num)/$ccc)*$ccc;
//			echo "value=="; var_dump( $bbb ); echo "<br><br>";
//			
									
	//	echo "value=="; var_dump( $aaa ); echo "<br><br>";
		
		
		
//	}



//
//
//
//
//$fn = "weekly_work_plan_20210618095712.pdf";
//
//
//$pwd = __DIR__;
//
//echo "value=="; var_dump( $pwd ); echo "<br><br>";
//


//$file = 'weekly_work_plan_20210618095712.pdf';
////$filename = 'weekly_work_plan_20210618095712.pdf';
//$file = '/home/p-sys/tmp/pdf/weekly_work_plan_20210618090511.pdf';
//$filename = '/home/p-sys/tmp/pdf/weekly_work_plan_20210618090511.pdf';
//
//
//
//
//header('Content-type: application/pdf');
//header('Content-Disposition: inline; filename="' . $filename . '"');
//header("Last-Modified: ". gmdate("D, d M Y H:i:s"). " GMT");
//header("Expires: Sat, 26 Jul 2097 05:00:00 GMT");
//header("Cache-Control: public, must-revalidate, max-age=0");
////////////header("Cache-Control: private, max-age=86400");
//
////header('Content-Transfer-Encoding: binary');
//header('Content-Length: ' . filesize($file));
////header('Accept-Ranges: bytes');
//@readfile($file);
//
//die;

//////　$this->output
////// 　　　　->set_content_type("application/pdf")
//////         ->set_header('Content-Disposition: inline; filename=sample.pdf')
//////// 追加ここから
//////         ->set_header('Last-Modified: Fri Jan 01 2010 00:00:00 GMT') 
//////         ->set_header('Expires: Fri Jan 01 2019 00:00:00 GMT') // お試しで未来日を入れる
//////         ->set_header('Cache-Control: private, max-age=86400') // お試しで1日にしてみる
//////
//////



//$body = $_POST['name']." 様\n";
//$body.="下記内容でお問い合わせを受け付けました。\n\n";
//$body.="【お問い合わせ内容】\n".$_POST['contact'];
//
//
//
//
//require $d. "app/config/config.php";
//
//
//require 'app/models/php_mailer.php';
//
//$p = new php_mailer();
//$phpmailer = $p->init();
//$phpmailer->Sender = 'uesugi@perch.co.jp'; //Return-Pathの設定
//$phpmailer->addAddress("hirotaro5656@yahoo.co.jp"); //to
//
//$phpmailer->From = 'uesugi@perch.co.jp'; //差出人メールアドレス
//$phpmailer->FromName = 'PHPMailer Test'; //送信元表記名
//$phpmailer->Subject = 'お問合わせを受け付けました。'; // 件名
//$phpmailer->Body = $body; //本文
////
//
//if($phpmailer->send()) //送信実行
//{
//    echo 'success';
//}
//else
//{
//    echo 'fail';
//}
//
//
//echo "1=="; var_dump( $phpmailer ); echo "<br><br>";




die;


////////
////////
////////
////////use PHPMailer\PHPMailer\PHPMailer;
////////
////////require 'PHPMailer/src/Exception.php';
////////require 'PHPMailer/src/PHPMailer.php';
////////require 'PHPMailer/src/SMTP.php';
////////require 'PHPMailer/language/phpmailer.lang-ja.php';
////////
////////
////////$phpmailer = new PHPMailer();
//////// 
////////$body = $_POST['name']." 様\n";
////////$body.="下記内容でお問い合わせを受け付けました。\n\n";
////////$body.="【お問い合わせ内容】\n".$_POST['contact'];
//////// 
////////$gmail_smtp = true;
//////// 
////////if ($gmail_smtp === true)
////////{
////////    $phpmailer->isSMTP();
////////    $phpmailer->SMTPAuth   = true;
////////    $phpmailer->Host       = 'smtp.perch.co.jp';
////////    $phpmailer->Username   = 'uesugi@perch.co.jp';
////////    $phpmailer->Password   = 'Uesugi0071'; //生成されたアプリ パスワード
////////    $phpmailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
////////    $phpmailer->Port       = 587;
////////}
////////
////////$phpmailer->SMTPDebug = 4;
////////
////////
////////
////////
////////$phpmailer->SMTPOptions = array(  
////////'ssl' => array(  
////////           'verify_peer' => false,  
////////           'verify_peer_name' => false,  
////////       )  
////////);  
////////
////////
////////
////////$phpmailer->CharSet = 'utf-8'; //日本語設定
//////// 
////////$phpmailer->Sender = 'uesugi@perch.co.jp'; //Return-Pathの設定
//////// 
////////$phpmailer->addAddress("hirotaro5656@yahoo.co.jp"); //to
//////// 
////////////$phpmailer->addCc('yyyy@example.co.jp'); //cc
//////////// 
////////////$phpmailer->addBcc('zzzz@example.co.jp'); //bcc
//////////// 
////////$phpmailer->From = 'uesugi@perch.co.jp'; //差出人メールアドレス
//////// 
////////$phpmailer->FromName = 'PHPMailer Test'; //送信元表記名
//////// 
////////$phpmailer->Subject = 'お問合わせを受け付けました。'; // 件名
//////// 
////////$phpmailer->Body = $body; //本文
//////// 
////////if($phpmailer->send()) //送信実行
////////{
////////    echo 'success';
////////}
////////else
////////{
////////    echo 'fail';
////////}




//////////
//////////use PHPMailer\PHPMailer\PHPMailer;
//////////use PHPMailer\PHPMailer\Exception;
//////////
//////////require 'PHPMailer/src/Exception.php';
//////////require 'PHPMailer/src/PHPMailer.php';
//////////require 'PHPMailer/src/SMTP.php';
//////////require 'PHPMailer/language/phpmailer.lang-ja.php';
//////////
//////////$mail = new PHPMailer(true); // Passing `true` enables exceptions
//////////
//////////
//try {
////////Server settings
//////$mail->SMTPDebug = 2; // Enable verbose debug output
//////$mail->isSMTP(); // Set mailer to use SMTP
//////$mail->Host = 'smtp.perch.co.jp'; // Specify main and backup SMTP servers
//////$mail->SMTPAuth = true; // Enable SMTP authentication
//////$mail->Username = 'uesugi@perch.co.jp'; // SMTP username
//////$mail->Password = 'Uesugi0071'; // SMTP password
//////$mail->SMTPSecure = 'ssl'; // Enable TLS encryption, `ssl` also accepted
//////$mail->Port = 465; // TCP port to connect to (ssl:465)
//
//
//
////////
//////////Recipients
////////$mail->setFrom('aaaa@bbbbb.cccc', 'MEGEFEPS'); // 送信者のメールアドレスと名前
////////$mail->addAddress('hirotaro5656@yahoo.co.jp', 'aaaaaaa'); // 送信先のメールアドレスと名前
////////// $mail->addAddress('****@gmail.com'); // 送信先追加
////////// $mail->addReplyTo('****@gmail.com', '****'); // 返信先
////////// $mail->addCC('****@gmail.com'); // CC
////////// $mail->addBCC('****@gmail.com'); // BCc
////////
//////////Attachments 添付ファイル
////////// $mail->addAttachment('/var/tmp/file.tar.gz'); // Add attachments
////////// $mail->addAttachment('/tmp/image.jpg', 'new.jpg'); // Optional name
////////
//////////Content 送信内容
////////// $mail->isHTML(true); // Set email format to HTML HTML形式で送るかどうか
////////$mail->Subject = 'tets'; // 件名
////////$mail->Body = 'testtesttestです'; // 本文
////////// $mail->AltBody = ''; // HTML形式で送る場合の非HTML本文
////////
////////$mail->send();
//}

















//
//mb_language("Japanese");
//mb_internal_encoding("UTF-8");
//
//
//
//mb_send_mail(送信先,タイトル,本文,追加ヘッダ,追加コマンドラインパラメータ)
//
//////////////////
//////////////////	mb_language("Japanese");
//////////////////	mb_internal_encoding("UTF-8");
//////////////////
//////////////////	$mailfrom="From:" .mb_encode_mimeheader("上﨑　髙郎") ."<exaaaaa@example.com>";
//////////////////
//////////////////
//////////////////	$to = "hirotaro5656@yahoo.co.jp";
//////////////////	$title = "PHPでのメール送信について";
//////////////////	$content = "こんにちは。";
//////////////////	if(mb_send_mail($to, $title, $content, $mailfrom)){
//////////////////	echo "メールを送信しました";
//////////////////	} else {
//////////////////	echo "メールの送信に失敗しました";
//////////////////	};


?>
