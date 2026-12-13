<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['role'] === 'employee') {
} else {
	header("Location: ../login.php");
	$_SESSION['login_error'] = "You must be logged in to access this page.";
	exit();
}
$currentTheme = $_COOKIE['theme']; // dark || light
?>
<!DOCTYPE html>
<html lang='en'>

<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="./assets/css/<?php echo $currentTheme ?>.css">
</head>

<body>
	<style>
		table,
		th,
		td {
			border: 1px solid black;
			border-collapse: collapse;
			padding: 5px;
		}
	</style>
	<h1>Welcome employee, <?php echo $_SESSION['email'] ?></h1>
	<p>You last logged in on: <?php echo $_SESSION['last_login'] ?></p>
	<a href="../profile.php">Visit and edit your profile</a>
	<a href="../controller/themeController.php?currentPage=dashboard">Switch to <?php echo $currentTheme === "light" ? "dark" : "light" ?> mode</a>
	<br>
	<h3>User Information</h3>
	<button onclick="loadUserData()">Load User Data</button>
	<table id="users_table">
		<tr>
			<th>Name</th>
			<th>Email</th>
		</tr>
	</table>
	<br>
	<a href="../../controller/logoutController.php">Logout</a>
	<script>
		function updateUsersTable(users) {
			users = JSON.parse(xhr.responseText);
			console.log(users);
			let table = document.getElementById("users_table");

			for (let i = 0; i < users.length; i++) {
				let row = document.createElement('tr');
				let name_cell = document.createElement('td');
				let email_cell = document.createElement('td');

				name_cell.innerText = users[i][0];
				email_cell.innerText = users[i][1];

				row.appendChild(name_cell);
				row.appendChild(email_cell);

				table.appendChild(row);
			}
		}

		function loadUserData() {
			// call API by sending a HTTP GET request to
			let URL = 'http://localhost:80/wtl/finalterm/lab3/proect/api/users.php';

			// =======================================
			// Synchronous Way
			// =======================================
			// let xhr = new XMLHttpRequest();
			// xhr.open('GET', URL, false); // false = Synchronous
			// xhr.send();
			// users = JSON.parse(xhr.responseText);
			// and then update the page with the user data
			// ========================================

			// =======================================
			// Asynchronous Way
			// =======================================
			let xhr = new XMLHttpRequest();
			xhr.open("GET", URL, false); // true = Asynchronous
			xhr.onreadystatechange = function() {
				if (xhr.readyState === 4) { // response received
					if (xhr.status === 200) { // 200 OK -> data ready in xhr.responseText
						updateUsersTable(xhr.responseText);
					} else if (xhr.status === 404) {
						alert("API not found");
					} else if (xhr.status === 500) {
						alert("Internal Server Error");
					} else {
						alert("Error: " + xhr.status);
					}
				}
			}
			xhr.send();
		}
	</script>
</body>

</html>