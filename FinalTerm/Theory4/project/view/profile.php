<?php
	if (isset($_GET['nameErr'])) {
		$nameErr = $_GET['nameErr'];
	}
	if (isset($_GET['emailErr'])) {
		$emailErr = $_GET['emailErr'];
	}
	if (isset($_GET['websiteErr'])) {
		$websiteErr = $_GET['websiteErr'];
	}
	if (isset($_GET['profilePicError'])) {
		$profilePicErr = $_GET['profilePicError'];
	}

	$namePrevValue = $_GET['namePrevValue'];
	$emailPrevValue = $_GET['emailPrevValue'];
	$websitePrevValue = $_GET['websitePrevValue'];
?>
<html>
	<head>
		<title>My Profile</title>
	</head>
	<body>
		<h1>Welcome to Your Profile, $name</h1>
		<img width="50px" height="50px" src="../uploads/rahim.png">
		<form action="../controller/profileUpdateController.php" method="post" enctype="multipart/form-data">
			Please upload your profile picture
			<br>
			<input type="file" id="profile_pic" name="profile_pic">
			<br>
			<span style="color: red; font-size: smaller;"><?php echo $profilePicErr ?></span>
			<br>
			Name: <input type="text" id="name" name="name" value="<?php echo $namePrevValue ?>"> *
			<br>
			<span style="color: red; font-size: smaller;"><?php echo $nameErr ?></span>
			<br>
			Email: <input type="email" id="email" name="email" value="<?php echo $emailPrevValue?>"> *
			<br>
			<span style="color: red; font-size: smaller;"><?php echo $emailErr ?></span>
			<br>
			Website: <input type="text" id="website" name="website" value="<?php echo $websitePrevValue?>">
			<br>
			<span style="color: red; font-size: smaller;"><?php echo $websiteErr ?></span>
			<br>
			<br>
			<input type="submit" value="Update Profile">
		</form>
	<a href="../controller/themeController.php?currentPage=profile">Switch to dark mode</a>
	</body>
</html>