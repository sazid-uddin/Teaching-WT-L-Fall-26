<?php

session_start();
// check session for authentication

// URL: localhost:80/wtl/finalterm/lab3/project/api/users.php
// METHOD: GET

require_once("../model/UserModel.php");

$userModelObj = new UserModel();
$users = $userModelObj->getUserList();
echo json_encode($users);
