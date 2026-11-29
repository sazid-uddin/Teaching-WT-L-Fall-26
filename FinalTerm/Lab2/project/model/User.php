<?php
class User
{
	function registerUser($email, $password, $confirm_password)
	{
		echo "registerUser Called";
		if ($password !== $confirm_password) {
			setcookie("registerError", "Password and Confirm Password do not match", time() + 5);
			header("Location: ../view/register.php");
			exit();
		}
		// check if account already exists in dummy DB
		$usersList = [
			["email" => "abc@aiub.edu", "password"=>"1234", "role"=>"student"],
			["email" => "xyz@aiub.edu", "password"=>"1234", "role"=>"teacher"]
		];

		// check if account already exists in dummy DB
		for($i = 0; $i < count($usersList); $i++) {
			if ($usersList[$i]['email'] === $email) {
				setcookie("registerError", "Account already exists", time() + 5);
				header("Location: ../view/register.php");
				exit();
			}
		}

		// if we reach here, the account doesn't exist
		// add the new user to the dummy DB
		// password hashing
		$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

		$usersList[] = ["email" => $email, "password" => $hashedPassword, "role" => "student"];
	}

	function checkLogin($email, $password)
	{
		echo "checkLogin Called";

		$usersList = [
			["email" => "abc@aiub.edu", "password"=>"1234", "role"=>"student"],
			["email" => "xyz@aiub.edu", "password"=>"1234", "role"=>"teacher"],
			["email" => "def@aiub.edu", "password"=>"falwjflakwjeglawjgeliawjeg", "role"=>"student"]
		];

		// check if account exists in dummy DB
		for($i = 0; $i < count($usersList); $i++) {
			if ($usersList[$i]['email'] === $email) {
				// account found -> check password
				// convert given password to hashed password and compare with stored hashed password
				if (password_verify($password, $usersList[$i]['password'])) {
					// login successful -> return role
					return $usersList[$i]['role'];
				} else {
					// password incorrect
					return "";
				}
			} 
		}
		return "";
	}
}
