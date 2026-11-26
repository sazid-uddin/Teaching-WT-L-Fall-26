<?php
// echo "theme controller called";
$current_theme = $_GET['current_theme'];
if ($current_theme == 'light') {
	setcookie("theme", "dark", time()+3600*24*30,"/");
} else {
	setcookie("theme", "light", time()+3600*24*30,"/");
}
$current_page = $_GET['current_page']; // login
header("Location: ../view/$current_page.php");
