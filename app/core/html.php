<?php
class html
{
	static function e($v)
	{
		return htmlspecialchars($v);
	}

	static function nf($v, $e = "")
	{
		if ($v > 0) {
			return number_format(str_replace(",", "", $v));
		} else {
			return $e;
		}
	}

	static function tf($f, $rt = "", $rf = "")
	{
		return $f ? $rt : $rf;
	}

	static function autoNumber($f, $r = "（自動採番）")
	{
		return $f ? $f : $r;
	}

	static function options($options, $selected = null)
	{
		$output = "";
		if (is_array($options)) {
			foreach ($options as $_k => $_v) {
				$output .= '<option value="'. $_k. '"'. (strcmp($_k, $selected) == 0 ? ' selected' : ''). '>'. $_v. '</option>'. "\n";
			}
		}
		return $output;
	}

	static function radios($name = "", $options = array(), $selected = null, $sp = "")
	{
		$outputs = array();
		if (is_array($options)) {
			foreach ($options as $_k => $_v) {
				$outputs[] = '<label><input type="radio" name="'. $name. '" value="'. $_k. '" '
							. (strcmp($_k, $selected) == 0 ? ' checked="checked"' : ''). '> '. $_v. '</label>';
			}
		}
		return implode($sp, $outputs);
	}
	
	static function checkboxes($name = "", $options = array(), $selected = null, $sp = "")
	{
		$outputs = array();
		if (is_array($options)) {
			foreach ($options as $_k => $_v) {
				if (is_array($selected)) {
					$checked = (in_array($_k, $selected) ? ' checked="checked"' : '');
				} else {
					$checked = (strcmp($_k, $selected) == 0 ? ' checked="checked"' : '');
				}
				$outputs[] = '<label><input type="checkbox" name="'. $name. '" value="'. $_k. '" '. $checked. '> '. $_v. '</label>';
			}
		}
		return implode($sp, $outputs);
	}

	static function checked($f, $s = "checked")
	{
		return $f ? $s : "";
	}

	static function dateFormat($d, $f = null, $e = null)
	{
		if ($f == null) {
			//$f = "Y年n月j日";
			$f = "Y-m-d";
		}
		$t = strtotime($d);
		if ($d == "0000-00-00" || $d == "0000-00-00 00:00:00" || $d == "") {
			return $e;
		} else {
			return date($f, $t);
		}

//		if ($d == "0000-00-00" || $d == "0000-00-00 00:00:00" || $d == "") {
//			return $e;
//		} elseif ($t > 10000) {
//			return date($f, $t);
//		} else {
//			return $e;
//		}
	}

	static function range($v1, $v2)
	{
		$r = array();
		if ($v1 <= $v2) {
			for ($i = $v1; $i <= $v2; ++$i) {
				$r[$i] = $i;
			}
		} else {
			for ($i = $v1; $i >= $v2; --$i) {
				$r[$i] = $i;
			}
		}
		return $r;
	}

	static function pager($m, $query, $href = "?")
	{
		$count = $m->search_count;
		$limit = $m->searchCondition["limit"];
		$offset = $m->searchCondition["offset"];
		unset($query["offset"]);
		$query = http_build_query($query);
		if ($count > 0 && $limit > 0) {
			$a = array();
			foreach (range($offset - $limit * 5, $offset + $limit * 5, $limit) as $k => $v) {
				if ($v + $limit > 0 && $v < $count) {
					$a[] = $v < 0 ? 0 : $v;
				}
			}
			$x = array();
			if ($a[0] > 0) {
				$x[] = '<li><a href="'. $href. $query. '&offset=0">1</a></li>';
				if ($a[0] > $limit) {
					$x[] = '<li><a href="'. $href. $query. '&offset=0">...</a></li>';
				}
			}
			foreach ($a as $v) {
				$x[] = '<li'. ($v == $offset ? ' class="active"' : ''). '><a href="'. $href. $query. '&offset='. $v. '"> '. (ceil($v / $limit) + 1). '</a></li>';
			}
			if (end($a) < $count - $limit) {
				if (end($a) < $count - $limit - $limit) {
					$x[] = '<li><a href="'. $href. $query. '&offset='. (ceil((($count / $limit) * $limit) - $limit)). '">...</a></li>';
				}
				$x[] = '<li><a href="'. $href. $query. '&offset='. (ceil((($count / $limit) * $limit) - $limit)). '">'. (ceil($count / $limit) ). '</a></li>';
			}
			return '<div class="text-center c-pagination"><ul class="pagination">'. implode('', $x). '</ul></div>';
		}
	}

	static function pageInfo($m)
	{
		$s = $m->searchCondition["offset"] + 1;
		$e = min($m->searchCondition["offset"] + $m->searchCondition["limit"], $m->search_count);
		return '<div class="cPageInfo">'. number_format($m->search_count). "件中 ". number_format($s). " - ". number_format($e). "件目</div>";
	}

	static function bq($b, $c = array(), $d = array())
	{
		//URLのクエリ文字列を$bのパラメータで作るが$cのパラメータを上書きし$dのパラメータは除去する
		//orderだけ変えたい、offsetだけ変えたいなどに使う
		return http_build_query(array_diff_key(array_merge($b, $c), $d));
	}

	static function htmlMessages($a, $c = "alert alert-danger")
	{
		$s = "";
		if ($a && is_array($a)) {
			$s .= '<div class="'. $c. '"><ul>';
			foreach ($a as $k => $v) {
				$s .= '<li>'. $v. '</li>';
			}
			$s .= '</ul></div>';
		}
		return $s;
	}
}
