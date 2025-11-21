<?php

include __DIR__ . "/fx.php";

$utenti = [
	"luca",
	"mario",
	"marco"
];

$esito = isUserValid( $utenti, $_GET["user"] ?? "" );

?>

<!DOCTYPE html>
<html>
	<head>
	</head>
	<body>
		<div><?php echo $esito; ?></div>
	</body>
</html>