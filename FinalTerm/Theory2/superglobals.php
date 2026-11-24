<?php
// var_dump($_SERVER);

// PHP Supergloab vairables
// $_SERVER: Contains information about the server and the current request.
// $_GET: Contains the values of the GET method.
// $_POST: Contains the values of the POST method.
// $_COOKIE: Contains the values of the cookies.
// $_SESSION: Contains the values of the session variables.
// and more...

echo "<h1>PHP Superglobals</h1>";
echo "<h2>_SERVER</h2>";
foreach($_SERVER as $k => $v) {
	echo "$k : $v <br>";
}
echo "<br>";