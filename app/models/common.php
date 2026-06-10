<?php
/**
 * 
 * みんなが使えそうな関数はここに作ろう
 * 
 */
class common
{
	//指定フォルダ配下にフォルダ作成
	static function create_exists_dir($path)
	{
		if (strlen($path) != 0) {
			$dir = explode("/", $path);
			foreach ($dir as $key => $val) {
				$dir_path = "";
				for($i = 1; $i <= $key; $i++) {
					$dir_path .= "/". $dir[$i];
				}
				if (!is_dir($dir_path)) {
					if ($dir_path != "") {
						exec("mkdir -m 777 ". $dir_path, $r, $e);
					}
				}
			}
		}
		return $path;
	}

	//指定フォルダ配下に日のフォルダ作成
	static function create_d_dir($path)
	{
		if (strlen($path) != 0) {
			$ymd	= date("Ymd");

			//年月日フォルダ作成
			if (!(is_dir($path. "/". $ymd))) {
				mkdir($path. "/". $ymd, 0777);
			}

			$dir_info = $path. "/". $ymd;

			return $dir_info;
		}
	}

	//指定フォルダ配下に年月日のフォルダ作成
	static function create_ymd_dir($path)
	{
		if (strlen($path) != 0) {
			$year	= date("Y");
			$month	= date("m");
			$day	= date("d");

			//年フォルダ作成
			if (!(is_dir($path. "/". $year. "/"))) {
				mkdir($path. "/". $year. "/", 0777);
			}
			//年月フォルダ作成
			if (!(is_dir($path. "/". $year. "/". $year. $month. "/"))) {
				mkdir($path. "/". $year. "/". $year. $month. "/", 0777);
			}
			//年月日フォルダ作成
			if (!(is_dir($path. "/". $year. "/". $year. $month. "/". $year. $month. $day))) {
				mkdir($path. "/". $year. "/". $year. $month. "/". $year. $month. $day, 0777);
			}

			$dir_info = $path. "/". $year. "/". $year. $month. "/". $year. $month. $day;

			return $dir_info;
		}
	}

	//指定フォルダ削除
	static function rm_rf($dir) {
		if (!is_dir($dir)) {
        	return false;
    	} else {
        	$filelist = scandir($dir);

	        foreach ($filelist as $filename) {
	            if ($filename == "." || $filename == "..") {
	                continue;
	            }
	            if (is_dir($dir. "/". $filename)) {
	                rm_rf($dir. "/". $filename);
	            } else {
	                unlink($dir. "/". $filename);
	            }
	        }
    	}
	    rmdir($dir);
	    return true;
	}

	//リンク用パラメータ文字列生成
	//$link_type
	// to	:どっかの画面→検索画面
	// from	:検索画面→どっかの画面
	// etc	:検索画面以外
	static function create_add_link($link_type, $map, $request, $str = "&")
	{
		$add_key = "";
		$add_value = "";
		$prefix = "map_";

		//どっかの画面→検索画面
		if ($link_type == constant::$link_type["to"]) {
			$add_value = $prefix;
		//検索画面→どっかの画面
		} elseif ($link_type == constant::$link_type["from"]) {
			$add_key = $prefix;
		//検索画面以外
		} elseif ($link_type == constant::$link_type["etc"]) {
			$add_key = $prefix;
			$add_value = $prefix;
		}

		//リンク文字列生成
		foreach ($map as $key => $value) {
			$_link[] = $add_key. $value. "=". $request[$add_value. $value];
		}
		return $str. implode("&", (array)$_link);
	}

	//リンク用パラメータ文字列生成を呼び出してまとめて作成
	//呼出し元で1個ずつ作るのは面倒なのでここでまとめて作成
	// to	:どっかの画面→検索画面
	// from	:検索画面→どっかの画面
	// etc	:検索画面以外
	static function add_condition_link($map, $request, $str = "&")
	{
		$r["to"] = self::create_add_link(constant::$link_type["to"], $map, $request, $str);
		$r["from"] = self::create_add_link(constant::$link_type["from"], $map, $request, $str);
		$r["etc"] = self::create_add_link(constant::$link_type["etc"], $map, $request, $str);
		return $r;
	}

	//DBで保持している設定内容取得
	static function setting_value($m_setting_info_id)
	{
		$q = "
			   select m_setting_info_value
				 from m_setting_info
				where m_setting_info_id = '". $m_setting_info_id. "'";
		$s = app::$db->query($q);
		$o = $s->fetch();
		if ($o === false) {
			$o = new stdClass();
		}
		return $o->m_setting_info_value;
	}

	//よく使うwhere句を生成
	static function set_where($condition)
	{
		$where = array();
		foreach ($condition as $key => $value) {
			$keyExplode = explode(".", $key);

			if (!$keyExplode[2]) {
				//通常の検索条件
				if (!in_array($key, constant::$escape)) {
					if (strlen($value)) {
						$where[] = $key. " = '". addslashes(trim($value)). "'";
					}
				}
			} else {
				switch ($keyExplode[2]) {
					//like検索
					case "like":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " like '%". addslashes(trim($value)). "%'";
						}
						break;

					//like検索(前方一致)
					case "b_like":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " like '". addslashes(trim($value)). "%'";
						}
						break;

					//like検索(後方一致)
					case "a_like":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " like '%". addslashes(trim($value)). "'";
						}
						break;

					//not検索
					case "not":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " != '". addslashes(trim($value)). "'";
						}
						break;

					//数字系
					case "num":
						if (strlen($value))	{
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " = ". (int)$value;
						}
						break;

					//from
					case "from":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " >= '". addslashes(trim($value)). "'";
						}
						break;

					//to
					case "to":
						if (strlen($value)) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " <= '". addslashes(trim($value)). "'";
						}
						break;

					//or
					case "or":
						if (strlen($value)) {
							$where[] = "((". $keyExplode[0]. ".". $keyExplode[1]. " = '". addslashes(trim($value)). "') or (". $keyExplode[3]. ".". $keyExplode[4]. " = '". addslashes(trim($value)). "'))";
						}
						break;

					//複数選択
					case "arr":
						if (strlen($value[0])) {
							$where[] = $keyExplode[0]. ".". $keyExplode[1]. " in ('". implode("','", $value). "')";
						}
						break;
				}
			}
		}
		return $where;
	}

	//祝日をgoogle先生より取得
	//https://nodoame.net/archives/6400
	//を参考に作成
	static function get_holidays($from_year, $to_year)
	{
		$holidays = array();

		// 取得期間
		$from_ymd  = date($from_year. "-01-01\T00:00:00\Z");
		$to_ymd = date($to_year. "-12-31\T00:00:00\Z");

		//APIキー
		$apiKey = "AIzaSyAhG-mldQcUtm-miJb3LHzmCH_57cehUb4";

		//カレンダーID 
		$calendar_id = urlencode('japanese__ja@holiday.calendar.google.com');

		//取得先
		$url = "https://www.googleapis.com/calendar/v3/calendars/". $calendar_id. "/events?key=". $apiKey. "&timeMin={$from_ymd}&timeMax={$to_ymd}&maxResults=50&orderBy=startTime&singleEvents=true";

		if ($results = file_get_contents($url, true)) {
			//JSON形式で取得した情報を配列に格納
			$results = json_decode($results);

			//年月日をキー、祝日名を配列に格納
			foreach ($results->items as $item) {
				$date = strtotime((string)$item->start->date);
				$title = (string)$item->summary;
				$holidays[date("Y-m-d", $date)] = $title;
			}
		}

		return $holidays; 
	}

	//ファイル出力
	static function put_file($fn, $s)
	{
		$s = mb_convert_encoding($s, "sjis-win", mb_internal_encoding());
		file_put_contents($fn, $s, FILE_APPEND);
	}
}
