<?php 
session_start();
session_unset();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Welcome Screen</title>
</head>
<body>

	<div>
		<h1>PHP Sessions - Delete</h1>
		<p>Sessione svuotata</p>
		<pre><?php var_dump($_SESSION) ?></pre>
		<a href="leggi.php">Leggi i dati</a>
	    <a href="scrivi.php">Scrivi i dati</a>
	</div>
	
</body>
</html>