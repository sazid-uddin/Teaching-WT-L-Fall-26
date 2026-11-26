<?php
require_once("../model/User.php");
// collect login form data
echo "Login controller called <br>";
// SUPER GLOBAL VARIABLES
// var_dump($_GET);
// var_dump($_POST);
$email = $_POST['email'];
$password = $_POST['password'];

$userModelObj = new User();
$loginSuccessful = $userModelObj->checkLogin($email, $password);
if($loginSuccessful) {
	// redirect to dashboard
	header("Location: ../view/dashboard.php");
} else {
	// redirect to login page (with error message, but how? We will learn in the future)
	header("Location: ../view/login.php");
}

