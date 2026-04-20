<!DOCTYPE html>
<html lang="en">
    <head>
        <title>Paint For All</title>
	    <meta charset="UTF-8">
	    <link rel="stylesheet" href="../config/styles.css">
	    <link rel="icon" type="image/x-icon" href="../config/favicon.png">
	    <link rel="preconnect" href="https://fonts.googleapis.com">
	    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	    <link href="https://fonts.googleapis.com/css2?family=Playpen+Sans+Arabic:wght@100..800&display=swap" rel="stylesheet">
    </head>
<body>
    <header>
			<h1>
				Paint For All
			</h1>
			<div id="user_notify">
				<p id="login-title">Not Logged in fueuhfueufsuhfusehfusehfhi!</p>
				<button type="button" id="login-redirect"><p>Login</p></button>
			</div>
		</header>
		<div id="admin_mode_banner">
			<p>
				Admin Mode Enabled!
			</p>
		</div>
</body>
</html>

<?php

	require '../config/config.php';	

	function main()
	{
		$sql = new sql_access();
		echo "<script src='../config/main.js'>
		</script>";

		session_start();

		if (isset($_SESSION["admin"]) && $_SESSION['admin'] == 1) {
			echo "<script>logbut_func(true, '" . $_SESSION['user'] . "')</script>";
			echo "<script>document.getElementById('admin_mode_banner').style.display = 'block';</script>";
		} else if (isset($_SESSION["id"])) {
			echo "<script>logbut_func(true, '" . $_SESSION['user'] . "')</script>";
		} else {
			echo "<script>logbut_func(false, '')</script>";
		}
	}
	
	main();
?>