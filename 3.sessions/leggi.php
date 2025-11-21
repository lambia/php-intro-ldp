<?php 
session_start();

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
		<h1>PHP Sessions - Read</h1>
		<p>Dati presenti in sessione: <?php echo $_SESSION["numero"] ?? "nessuno" ?></p>
	    <a href="scrivi.php">Cambia i dati</a>
		<a href="cancella.php">Cancella i dati</a>
	</div>
	
</body>
</html>