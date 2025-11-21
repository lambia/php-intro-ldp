<?php 
session_start();

$_SESSION["numero"] = rand(1, 100);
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
		<h1>PHP Sessions - Write</h1>
		<p>Dati scritti in sessione: <?php echo $_SESSION["numero"] ?></p>
		<a href="leggi.php">Leggi i dati</a>
		<a href="cancella.php">Cancella i dati</a>
	</div>
	
</body>
</html>