<?php
require_once('../model/userModel.php');

// formdata collect
// validation by calling model
$userModelObj = new UserModel();
$userModelObj->registerUser($_POST['email'], $_POST['password'], $_POST['confirm_password']);
