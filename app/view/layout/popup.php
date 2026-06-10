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
<body id="popup">

<div class="container main-container" style="margin-top: 30px;">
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