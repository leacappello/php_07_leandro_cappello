<?php

function checkLength($password) {
    return strlen($password) >= 8;
}

function checkNumber($password) {
    for ($i = 0; $i < strlen($password); $i++) {
        if (is_numeric($password[$i])) {
            return true;
        }
    }
    return false;
}

function checkUpper($password) {
    for ($i = 0; $i < strlen($password); $i++) {
        if (ctype_upper($password[$i])) {
            return true;
        }
    }
    return false;
}

// ✅ NUOVO: check caratteri speciali
function checkSpecial($password) {

    $specialChars = ['!', '@', '#', '$', '%', '&', '*'];

    for ($i = 0; $i < strlen($password); $i++) {
        if (in_array($password[$i], $specialChars)) {
            return true;
        }
    }

    return false;
}

function result($password) {

    if (!checkLength($password)) {
        echo "Errore: almeno 8 caratteri\n";
        return false;
    }

    if (!checkNumber($password)) {
        echo "Errore: almeno un numero\n";
        return false;
    }

    if (!checkUpper($password)) {
        echo "Errore: almeno una maiuscola\n";
        return false;
    }

    if (!checkSpecial($password)) {
        echo "Errore: almeno un carattere speciale (!,@,#,$,%,&,*)\n";
        return false;
    }

    echo "Password valida\n";
    return true;
}