<?php 
session_start();

if (empty($_SESSION['login_user'])) {
	
	header('location:login.php');
}else{}
?>

<!DOCTYPE html>
<html>
<head>
	<title>contact</title>
	<style type="text/css">
		img{
			background-size: cover;
			height: 100%;
			width: 100%;
		}

		button{
			color: white;
			background-color: red;
			width: 150px;
		}

		body{
			background-color: black
		}
	</style>
</head>
<body>
	<div>
		<a href="admin.php"><button>KEMBALI</button></a>
		<img src="contact.jpg">
		
	</div>
	<form method="POST" action="admin.php">
		<input type="button" name="button" placeholder="KEMBALI">
	</form>
</body>
</html>