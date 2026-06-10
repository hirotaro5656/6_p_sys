<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $this->title ?></title>

<link rel="stylesheet" type="text/css" href="/assets/css/bootstrap-3.3.7.min.css" />
<link rel="stylesheet" type="text/css" href="/assets/css/custom-theme/jquery-ui-1.11.4.min.css" />
<link rel="stylesheet" type="text/css" href="/assets/css/style.css" />

<script type="text/javascript" src="/assets/js/jquery-3.3.1.min.js"></script>
<script type="text/javascript" src="/assets/js/jquery-ui-1.11.4.custom.min.js"></script>
<script type="text/javascript" src="/assets/js/bootstrap-3.3.7.min.js"></script>
<script type="text/javascript" src="/assets/js/jquery.holidays.js"></script>					<!-- 祝日取得 -->
<script type="text/javascript" src="/assets/js/jquery.ympicker-1.8.21.js"></script>
<script type="text/javascript" src="/assets/js/app.js" id="js-appjs"></script>

<?php if (cns_system_setting == "test") { ?>
<style type="text/css">
	html, body { background: url(<?php echo app::$baseUrl; ?>/assets/img/test_bg.gif); }
</style>
<?php } elseif (cns_system_setting == "develop") { ?>
<style type="text/css">
	html, body { background: url(<?php echo app::$baseUrl; ?>/assets/img/dev_bg.gif); }
</style>
<?php } ?>

<?php echo $this->addHead; ?>
</head>
<body>
<div class="navbar navbar-default navbar-static-top">
	<div class="container">
		<div class="navbar-header">
			<div class="navbar-brand"><?php echo ($this->vars["module_title"] != "") ? "【". html::e($this->vars["module_title"]). "】" : ""; ?></div>
			<button class="navbar-toggle" type="button" data-toggle="collapse" data-target=".navbar-collapse">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
		</div>
		<div class="collapse navbar-collapse">
<?php if ($this->user->m_user_id) { ?>
			<ul class="nav navbar-nav">
				<li><a href="/">トップ</a></li>
<?php

	//メニュー表示
	//3階層ぐらいが限界と考える（bootstrap環境では2階層までが限界だった）
	$menu = app::$access->getAcos();
	$ul1 = "";
	foreach ($menu as $k1 => $v1) {
		if (substr_count($k1, "/") == 1 && $v1->m_authority_is_dir == 1) {
			$ul2 = "";
			foreach ($menu as $k2 => $v2) {
				if (strpos($k2, $k1. "/") === 0 && substr_count($k2, "/") == 2 && $v2->m_authority_hide_flg != 1) {
					$ul3 = "";
					foreach ($menu as $k3 => $v3) {
						if (strpos($k3, $k2. "/") === 0 && substr_count($k3, "/") == 3 && $v3->m_authority_hide_flg != 1) {
							$li3 = '<li><a href="'. $this->baseUrl. $k3. '">'. $v3->m_authority_name. '</a></li>';
							$ul3 .= $li3;
						}
					}
					if ($ul3) {
						$li2 = '<li class="dropdown">'. '<a href="'. $this->baseUrl. $k2. '" class="dropdown-toggle" data-toggle="dropdown">'. $v2->m_authority_name. ' <b class="caret"></b></a>'. '<ul class="dropdown-menu">'. $ul3. '</ul></li>';
					} else if ($v2->m_authority_is_dir != 1) {
						$li2 = '<li>'. '<a href="'. $this->baseUrl. $k2. '">'. $v2->m_authority_name. '</a>'. '</li>';
					} else {
						$li2 = "";
					}
					$ul2 .= $li2;
				}
			}
			if ($ul2) {
				$li1 = '<li class="dropdown">'. '<a href="'. $this->baseUrl. $k1. '" class="dropdown-toggle" data-toggle="dropdown">'. $v1->m_authority_name. ' <b class="caret"></b></a>'. '<ul class="dropdown-menu">'. $ul2. '</ul>'. '</li>';
			} else if ($v1->m_authority_is_dir != 1) {
				$li1 = '<li>'. '<a href="'. $this->baseUrl. $k1. '">'. $v1->m_authority_name. '</a>'. '</li>';
			} else {
				$li1 = "";
			}
			$ul1 .= $li1;
		}
	}
	echo $ul1;

?>
			</ul>
			<ul class="nav navbar-nav pull-right">
				<li class="dropdown">
					<a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon-user"></i> <?php echo $this->user->m_user_name; ?> <b class="caret"></b></a>
					<ul class="dropdown-menu">
						<li><a href="/account/settings">個人設定</a></li>
						<li class="divider"></li>
						<li><a href="/logout">ログアウト</a></li>
					</ul>
				</li>
			</ul>
<?php } ?>
		</div>
	</div>
</div>

<div class="container main-container">
	<div id="js-system-messages">
		<?php echo html::htmlMessages($this->errors); ?>
		<?php echo html::htmlMessages($this->messages, "alert alert-success"); ?>
	</div>
</div>

<div class="container main-container">
	<?php echo $this->contents; ?>
</div>

<div class="text-center" style="padding:15px; visibility:hidden;">
Mem: <?php echo memory_get_peak_usage() / 1000; ?>kb /
Time: <?php echo microtime(true) - $GLOBALS["app_start_time"]; ?>
</div>

</body>
</html>