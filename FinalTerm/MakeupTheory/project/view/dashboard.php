<!DOCTYPE html>
<html lang='en'>
<head>
	<meta charset='utf-8'>
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<title>Page Title</title>
	<?php
		if (isset($_COOKIE['theme'])) {
			$theme = $_COOKIE['theme'];
		} else { // default theme
			$theme = "light";
		}
	?>
	<link rel="stylesheet" type="text/css" href="./assets/<?php echo $theme?>.css">
	<link rel="stylesheet" type="text/css" href="./assets/common.css">
</head>
<body>
	<h1>Welcome, $email</h1>
	<a id="theme_button" href="../controller/themeController.php?current_theme=<?php echo $theme?>&current_page=dashboard">Change Theme to <?php echo $theme == 'dark' ? 'light' : 'dark' ?> mode</a>
</body>
</html>