<?php
require_once("../db/DBconn.php");
class User
{
	private $conn;

	public function __construct()
	{
		$db = new DBconn();
		$this->conn = $db->connect();
	}

	function registerUser($name, $email, $role, $password, $confirm_password)
	{
		// validation -> homework

		// insert into db
		$hashed_pass = password_hash($password, PASSWORD_DEFAULT);
		// echo $hashed_pass;
		$sql = "INSERT INTO users (`name`, `email`, `role`, `password`) VALUES ('$name', '$email', '$role', '$hashed_pass')";
		// echo $sql;
		$insertSuccess = $this->conn->query($sql);
		if ($insertSuccess) {
			return true;
	 	} else {
			return false;
		}
	}

	function checkLogin($email, $password)
	{
		$sql = "SELECT email, password, role FROM users where email = '$email';";
		echo $sql;
		$result = $this->conn->query($sql);
		if ($result->num_rows > 0) {
			while($row = $result->fetch_assoc()) {
				$hash = $row['password'];
				// account found -> check password
				$passwod_matched = password_verify($password, $hash);
				if ($passwod_matched) {
					// password matched
					return $row['role'];
				} else {
					return "";
				}
			}
		} else {
			// no account found
			return "";
		}

		return "";
	}
}
