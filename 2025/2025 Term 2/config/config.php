<?php

	define("address", "localhost");
	define("username", "root");
	define("password", "");
	define("database", "paint_shop");
	
	class sql_access {
		private
			// Connection var
			$conn;
		public
			function __construct() {
				$this->conn = mysqli_connect(address, username, password, database);
				if (mysqli_connect_errno()) {
					echo "Failed to connect to MySQL server! Error code: " . mysqli_connect_error();
					exit();
				}	
			}
			function query($sql) {
				$result = mysqli_query($this->conn, $sql);
				if (mysqli_num_rows($result) > 0) {
					while($row = mysqli_fetch_assoc($result)) {
						echo "id: " . $row["id"]. " - Name: " . $row["username"]. " " . $row["password"]. "<br>";
					}
				} else {
					echo "0 results";
				}
			}
			function login($username, $password) {
				$sql = "SELECT * FROM users WHERE username = '" . mysqli_real_escape_string($this->conn, $username) . "';";
				$result = mysqli_query($this->conn, $sql);
				if ((mysqli_num_rows($result) > 0) && (mysqli_num_rows($result) < 2)) {
					$row = mysqli_fetch_assoc($result);
					if (password_verify($password, $row["password"])) {
						return [$row["id"], $row["admin"]];
					}
				} else {
					echo "Login Failed!";
					return null;
				}
				return null;
			}
			function __destruct() {
				mysqli_close($this->conn);
			}
	}
?>
