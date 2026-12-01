<?php
session_start();
require_once("../model/User.php");
// collect login form data
// echo "Login controller called <br>";
// SUPER GLOBAL VARIABLES
// var_dump($_GET);
// var_dump($_POST);
$email = $_POST['email'];
$password = $_POST['password'];

// echo "Creating usermodel obj";
$userModelObj = new User();
// echo "calling user model";
$role = $userModelObj->checkLogin($email, $password);
echo "<br>role from user mode: $role";
if($role !== "") {
	// start a logged in session
	$_SESSION['logged_in'] = true;
	$_SESSION['user_email'] = $email;
	$_SESSION['last_login'] = time();
	$_SESSION['role'] = $role;
	// redirect to user specific dashboard
	if ($role === "student") {
		header("Location: ../view/student/dashboard.php");
	} else if ($role === "teacher") {
		header("Location: ../view/teacher/dashboard.php");
	} else {
		header("Location: ../view/dashboard.php");
	}
} else {
	// redirect to login page (with error message, but how? We will learn in the future)
	header("Location: ../view/login.php");
}

