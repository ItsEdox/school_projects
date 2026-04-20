<!DOCTYPE html>
<html lang="en">
	<head>
		<title>Paint For All - Paint Calculator</title>
		<meta charset="UTF-8">
		<link rel="stylesheet" href="../config/styles.css">
		<link rel="icon" type="image/x-icon" href="../config/favicon.png">
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Playpen+Sans+Arabic:wght@100..800&display=swap" rel="stylesheet">
	</head>
	<body class="calc-body-page"> 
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
		<div id="calc">
			<h1>Paint Calculator</h1>
			<button type="button" id="content-but-0">Start Now!</button>
			<div id="page-0">
				<form action="/paints" method="get"> 
					<label>WLH: (m) </label>
					<input id="width" type="number" class="wlh" required>
					<input id="length" type="number" class="wlh" required>
					<input id="height" type="number" class="wlh br" required>
					<br>
					<label>Spreading Rate: (m²)</label>
					<input id="spread" type="number" class="br" required>
					<br>
					<label># Of Coats: </label>
					<input id="num_of_coats" class="br" type="number" required>
					<br>
					<input value="Calculate" class="br" type="button" id="content-but-1">
					<h3 class="br" id="header_result">Your Result Is:</h3>
					<br>
					<input name="result" id="invis-result" class="br" type="number" readonly>
					<input id="content-but-2" type="submit" value="Browse For Paints!">
				</form>
			</div>
			</div>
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
		echo "<script src='app.js'>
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
