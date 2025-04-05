<?php
error_reporting(E_ALL);  // ✅ helps debug
ini_set('display_errors', 1);

require 'login.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $uname = $_POST['uname'];
    $pass = $_POST['pass'];

    if (login($uname, $pass)) {
      echo "<p style='color: green;'>Logged In: $uname</p>";
    } else {
        echo "<p style='color: red;'> Wrong credentials</p>";
    }
}
?>




<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title> SQL Injection - Safe and Unsafe Techniques </title>
	<link rel="icon" type="image/png"
		href="https://www.google.com/s2/favicons?domain=https://www.apachefriends.org/index.html">
</head>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
	integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

<style>
	body {
		background-color: #121212;
		/* Dark color */
		color: white;
		/* Text color */
		font-family: Arial, sans-serif;
	}

	h5 {
		color: black;
	}

	h1,
	p {
		text-align: center;
	}

	.card-container {
		display: grid;
		justify-content: center;
	}

	.card-img {
		padding-top: 1rem;
		padding-left: 1rem;
		margin: 1rem;
	}

	.example-container {
		display: grid;
		align-items: center;
	}

	.card-body {
		text-align: center;

	}

	.card-deck {
		margin: 0 0 1rem 0;
	}
</style>

<body>
	<div class="nav-container">
		<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
			<a class="navbar-brand" href="#">SQL Injection</a>
			<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
				aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-icon"></span>
			</button>

			<div class="collapse navbar-collapse" id="navbarSupportedContent">
				<ul class="navbar-nav mr-auto">
					<li class="nav-item active">
						<a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
					</li>

					<li class="nav-item">
						<a class="nav-link" href="scanner.php">Scanner</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="safe_login.php">Middleware</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="ml.php">ML model</a>
					</li>
				</ul>
			</div>
		</nav>
	</div>
	<h1> SQL Injection - Demo </h1>
	<div class="card-container">
		<div class="card mb-3" style="max-width: 540px;">
			<div class="row no-gutters">
				<div class="col-md-4">
					<img src="./download.png" class="card-img" alt="Server with injection">
				</div>
				<div class="col-md-8">
					<div class="card-body">
						<h5 class="card-title">Login</h5>

						<form action="" method="post">
							<label for="fname">Username:</label><br>
							<input type="text" id="uname" name="uname" placeholder="Enter Username"><br>
							<label for="lname">Password:</label><br>
							<input type="password" id="pass" name="pass" placeholder="Enter Password"><br>
							<input type="submit" id="btn" value="Login">
						</form>
					</div>
				</div>

			</div>


		</div>
	</div>
	</div>


</body>

</html>
