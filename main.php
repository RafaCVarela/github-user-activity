<?php

/*
    Programa que rastreia um usário do github.
    Projeto sugerido pelo roadmap.sh para desenvolvedor backend

    Feito por: Rafael Costa Varela
*/

// Preparando a API
include "enviroment.php";

/*
    O arquivo enviroment.php possui os dados básicos para utilização da
    API do GitHub, como:
        > API Token;
        > $options;
            > Cabeçalho e o método (na documentação da API existe os cabeçalhos essencias).
*/ 

// Criação de contexto

$context = stream_context_create($options);

// Interações básicas com usuário por CLI

echo "Digite o usuário do github a ser rastreado: ";

$line = trim(fgets(STDIN));
$url = 'https://api.github.com/users/' . $line . '/events?per_page=2';

echo "github-activity <" . $line . ">\n";

// Resposta da com a API

$response = file_get_contents($url, false, $context);

$data = json_decode($response, true);

echo print_r($data, true) . "\n";
