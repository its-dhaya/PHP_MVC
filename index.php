<?php
// require_once __DIR__.'/./Controllers/MainController.php';
require_once __DIR__ .'/./Config/FilePath.php';
load('Controllers/MainController.php');
$main = new MainController();
$main->main();
?>