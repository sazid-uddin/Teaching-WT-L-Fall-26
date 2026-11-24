<?php
require_once("../model/UserModel.php");
$userModelObj = new UserModel();
$erros_and_value = $userModelObj->validateForm($_POST['name'], $_POST['email'], $_POST['website'], $_POST['comment'], $_POST['gender']);
extract($erros_and_value['values']);
extract($erros_and_value['errors']);

if(
	$nameErr === "" &&
	$emailErr === "" &&
	$genderErr === "" &&
	$websiteErr === ""
) {
	echo "Form is valid";
	// save to database
} else {
	echo "Form is invalid";
	header("Location: ../view/form.php?nameErr=$nameErr&emailErr=$emailErr&genderErr=$genderErr&websiteErr=$websiteErr&nameValue=$nameValue&emailValue=$emailValue&websiteValue=$websiteValue&genderValue=$genderValue&commentValue=$commentValue");
}