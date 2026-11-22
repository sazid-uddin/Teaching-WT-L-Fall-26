<?php
class User
{
	function checkLogin($email, $password)
	{
		echo "checkLogin Called";

		$usersList = [
			["email" => "abc@aiub.edu", "password"=>"1234", "role"=>"student"],
			["email" => "xyz@aiub.edu", "password"=>"1234", "role"=>"teacher"]
		];

		// check if account exists in dummy DB
		for($i = 0; $i < count($usersList); $i++) {
			if ($usersList[$i]['email'] === $email) {
				// account found -> check password
				if ($password === $usersList[$i]['password']) {
					// login successful -> return true
					return true;
				} else {
					// password incorrect
					return false;
				}
			} 
		}
		return false;
	}
}
