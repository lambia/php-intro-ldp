<?php

// var_dump($_GET["user"]);

// $utente = "Utente Anononimo";
// if ( isset($_GET["user"]) && $_GET["user"]!="" ) {
// 	$utente = $_GET["user"];
// }

// $utente = isset($_GET["user"]) ? $_GET["user"] : "Utente Anononimo";

$utente = $_GET["user"] ?? "Utente Anononimo";

?>

<!DOCTYPE html>
<html>
	<head>
	</head>
	<body>
		<div>Benvenuto, <?php echo $utente ?>!</div>
	</body>
</html>