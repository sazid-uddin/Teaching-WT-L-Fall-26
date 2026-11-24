<?php
class UserModel
{
	function cleanInput($value)
	{
		$value = trim($value);
		$value = stripslashes($value);
		return $value;
	}
	function validateForm($name, $email, $website, $comment, $gender)
	{
		$nameErr = $emailErr = $genderErr = $websiteErr = "";

		$cleanedData = [];

		// foreach ($_POST as $k => $v) {
		// 	$cleanedData[$k] = $this->cleanInput($v);
		// }

		$cleanedData['name'] = $this->cleanInput($name);
		$cleanedData['email'] = $this->cleanInput($email);
		$cleanedData['website'] = $this->cleanInput($website);
		$cleanedData['comment'] = $this->cleanInput($comment);
		$cleanedData['gender'] = $this->cleanInput($gender);

		if ($cleanedData['name'] === "") {
			$nameErr = "Name is required";
		} else {
			if (!preg_match("/^[a-zA-Z-' ]*$/", $cleanedData['name'])) {
				$nameErr = "Name pattern is incorrect. Please use only letters.";
			}
		}
		if ($cleanedData['email'] === "") {
			$emailErr = "Email is required";
		} else {
			if (!filter_var($cleanedData['email'], FILTER_VALIDATE_EMAIL)) {
				$emailErr = "Email is invalid";
			}
		}
		if ($cleanedData['gender'] === "") {
			$genderErr = "Gender is required";
		}
		if (
			$cleanedData['website'] !== ""
			&& !filter_var($cleanedData['website'], FILTER_VALIDATE_URL)
		) {
			$websiteErr = "Website is not a valid URL";
		}
		// echo $nameErr;
		$nameValue = $cleanedData['name'];
		$emailValue = $cleanedData['email'];
		$websiteValue = $cleanedData['website'];
		$genderValue = $cleanedData['gender'];
		$commentValue = $_POST['comment'];

		return [
			'errors' => ["nameErr" => $nameErr, "emailErr" => $emailErr, "genderErr" => $genderErr, "websiteErr" => $websiteErr],
			'values' => ["nameValue" => $nameValue, "emailValue" => $emailValue, "websiteValue" => $websiteValue, "genderValue" => $genderValue, "commentValue" => $commentValue]
		];
	}
}
