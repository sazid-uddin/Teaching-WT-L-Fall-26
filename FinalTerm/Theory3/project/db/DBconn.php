<?php
class DBconn {
	// DB Connection needs 4 parameter
	private $host = 'localhost'; // ip address
	private $username = 'root';
	private $password = '';
	private $db_name = 'wtl';
	// optional: port number

	public function connect() {
		$conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);
		if ($conn->connect_error) {
			die("Connection failed: " . $conn->connect_error);
		}
		return $conn;
	}
}