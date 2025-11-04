<?php

/*
    Programa que rastreia um usário do github.
*/


// Interações básicas com usuário por CLI

echo "Digite o usuário do github a ser rastreado: ";
// $fin = fopen("php://stdin", "r");
// $line = fgets($fin);
$line = trim(fgets(STDIN));

echo "github-activity <" . $line . ">";
// Integarir com a API do github


// fclose($fin);
