<?php
// echo $_GET['nameErr'];
// echo "<br>";
// echo $_GET['emailErr'];
// echo "<br>";
// echo $_GET['genderErr'];
// echo "<br>";
// echo $_GET['websiteErr'];
?>
<!DOCTYPE html>
<html lang='en'>

<head>
	<title>Form Validation with PHP</title>
</head>

<body>
	<h1>PHP Form Validation Example</h1>
	<p style="color: red;">* required field</p>
	<form action="../controller/formController.php" method="post">
		Name: <input type="text" id="name" name="name" value="<?php echo $_GET['nameValue'] ?>"> <span style="color: red;">*</span> <br>
		<span style="color: red; font-size: smaller;"><?php echo $_GET['nameErr'] ?></span> <br>
		E-mail: <input type="email" id="email" name="email" value="<?php echo $_GET['emailValue'] ?>"> <span style="color: red;">*</span> <br>
		<span style="color: red; font-size: smaller;"><?php echo $_GET['emailErr'] ?></span> <br>
		Website: <input type="text" id="website" name="website" value="<?php echo $_GET['websiteValue'] ?>"> <br>
		<span style="color: red; font-size: smaller;"><?php echo $_GET['websiteErr'] ?></span> <br>
		Comment: <textarea id="comment" name="comment"><?php echo $_GET['commentValue'] ?></textarea> <br>
		Gender:
		<input type="radio" name="gender" id="male" value="male"> Male
		<input type="radio" name="gender" id="female" value="female"> Female
		<span style="color: red;">*</span>
		<span style="color: red; font-size: smaller;"><?php echo $_GET['genderErr'] ?></span> <br>
		<br>
		<input type="submit">
	</form>
</body>

</html>