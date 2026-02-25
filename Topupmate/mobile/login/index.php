<?php 

session_start();
$_GET["settings"] = "YES";

require_once("../home/includes/route.php");

$design = htmlspecialchars($data->logindesign, ENT_QUOTES, 'UTF-8');
$color = htmlspecialchars($data->sitecolor, ENT_QUOTES, 'UTF-8');
$name = htmlspecialchars($data->sitename, ENT_QUOTES, 'UTF-8');

include("login1.php");
?>