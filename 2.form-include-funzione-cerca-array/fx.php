<?php

function isUserValid($listaUtenti, $utenteDaValidare) {

	$message = "Utente non trovato";

	if( !isset($utenteDaValidare) || $utenteDaValidare=="" ) { // trim
		$message = "Non e' stato inserito alcun utente da verificare";
	} else {
		foreach ($listaUtenti as $utente) {
			if($utente == $utenteDaValidare) { // to lower case
				$message = "Utente valido";
				break;
			}
		}
	}

	return $message;
}