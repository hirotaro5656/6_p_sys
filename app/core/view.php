<?php
/**
 * view
 * 
 * 指定された基準のディレクトリからテンプレートを探し、表示する。
 * パラメータはだいたい vars にいれておく。
 * プロパティ search_xxx は検索機能用の便利組み込み機能。
 */
class view
{
	var $user;
	var $viewDir;
	var $baseUrl;
	var $moduleId;
	var $siteBaseUrl;

	var $layout;
	var $html;
	var $addHead;
	var $request = array();
	var $vars = array();
	var $errors = array();
	var $warnings = array();
	var $messages = array();

	var $title;
	var $contents;

	// エラー表示用
	var $inputError = array();

	function __construct()
	{
		$this->viewDir = app::$appDir. "/view";
		$this->user = app::$user;
		$this->baseUrl = app::$baseUrl;
		$this->moduleId = app::$moduleId;

		$this->layout = "layout/default.php";
		$this->html = null;

		$this->title = "p-sys";
	}

	function execute()
	{
		$this->contents = $this->render($this->html);
		//return $this->render($this->layout);

		// 入力エラーをinputの前後に表示する
		$html = $this->render($this->layout);
		return $this->convertForViewError($html);
	}

	function render($v)
	{
		$r = null;
		$f = $this->viewDir. "/". $v;
		$c = file_get_contents($f);
		if ($c !== false) {
			$p = pathinfo($f);
			switch ($p["extension"]) {
				case "php":
					$r = $this->_render(view::convertForView($c));
					break;

				default:
					$m = null;
					switch ($p["extension"]) {
						case "txt": $m = "text/plain"; break;
						case "html": $m = "text/html"; break;
						case "js": $m = "text/javascript"; break;
						case "css": $m = "text/css"; break;
						case "png": $m = "image/png"; break;
						case "gif": $m = "image/gif"; break;
						case "jpg": $m = "image/jpeg"; break;
					}
					header("Content-Type: ". $m);
					$r = $c;
					break;
			}
		}
		return $r;
	}

	function _render($s, $vars = array())
	{
		ob_start();
		eval("?>". $s);
		return ob_get_clean();
	}

	static function convertForEditor($s)
	{
		return str_replace(
				array('href="/', 'src="/'),
				array('href="./', 'src="./'),
				$s
			);
	}

	static function convertForDb($s)
	{
		return str_replace(
				array('href="./', 'src="./'),
				array('href="/', 'src="/'),
				$s
			);
	}

	static function convertForView($s)
	{
		return str_replace(
				array('href="/', 'src="/', 'action="/'),
				array('href="<?php echo $this->baseUrl ?>/', 'src="<?php echo $this->baseUrl ?>/', 'action="<?php echo $this->baseUrl ?>/'),
				$s
			);
	}


	function convertForViewError($s)
	{
		if (!$this->inputError) return $s;

		foreach($this->inputError as $error) {
			$m = array();

			// <'. $error['element']. '.*? この最短マッチがうまく効かずに他のフォームを巻き込むパターンがある
			if ($error["target"]) {
				$regex = '/(<'. $error["element"]. '[^<]*?"'. $error["target"]. '".*?>.*?<';
			} elseif ($error["name"]) {
				// nameに配列形式(a[b])を使っていることがあるのでピンポイントでエスケープしておく
				//str_replace(array('[',']'), array('\\[', '\\]'), $error['name']);
				$error["name"] = preg_replace('/(\[|\])/', "\\\\$1", $error["name"]);
				$regex = '/(<'. $error["element"]. '[^<]*? name="'. $error["name"]. '".*?>.*?<';
			} else {
				continue;
			}

			switch($error["element"]) {
				// 終了タグがあるもの。足りなければ追記で
				case "select":
				case "textarea":
				case "label":
				case "div":
				case "p":
				case "a":
					$regex .= '\/'. $error["element"]. '>.*?<)/s';
					break;
				default:
					$regex .= ')/s';
					break;
			}

			if (preg_match($regex, $s, $m)) {
				$html = $m[1];
				if ($error["name"]) {
					if(strstr($html, 'style="')) {
						$html = str_replace('style="', 'style="background-color: #ffcccc; ', $html);
					} else {
						$html = str_replace('<'. $error["element"], '<'. $error["element"]. ' style="background-color: #ffcccc;"', $html);
					}
				}

				if ($error["error"]) {
					if ($error["position"] == "before") {
						$html = '<span style="color: #ff0000;">'. $error["error"]. '</span>'. $html;
					} elseif (!$error["position"] || $error["position"] == "after") {
						$html = substr($html, 0, -1);
						$html .= '<span style="color: #ff0000;">'. $error["error"]. '</span>'. '<';
					}
				}
				$s = preg_replace($regex, $html, $s);
			}
		}
		return $s;
	}
}
