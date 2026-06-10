<?php
$this->layout = "layout/raw.php";
header("Location: ". rtrim($this->baseUrl, "/"). "/". trim($this->vars["location"], "/"), true, 303);
