<?php

require 'index.php';

do {
    $password = readline("Inserisci la password: ");

    if (result($password)) {
        break;
    } else {
        echo "Riprova...\n";
    }

} while (true);