<?php

/*
    Programa que rastreia um usário do github.
*/

// include "functions.php";

// Preparando a API
include "enviroment.php";

$context = stream_context_create($options);

// Interações básicas com usuário por CLI

echo "Digite o usuário do github a ser rastreado: ";

$line = trim(fgets(STDIN));
$url = 'https://api.github.com/users/' . $line . '/events';

echo "github-activity <" . $line . ">\n";


// dd($response = file_get_contents($url, false, $context));

// Interação com a API
try{
    $response = file_get_contents($url, false, $context);
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
// Resposta da API

if ($response === false){
    echo "Erro ao fazer requisição.\n";
    if (!empty($http_response_header) && is_array($http_response_header)){
        echo "Response headers:\n" . implode("\n", $http_response_header) . "\n";
    }
}else {
    $data = json_decode($response, true);
    
    if (is_array($data) || is_object($data)){
        echo print_r($data, true) . "\n";
    } else {
        echo $response . "\n";
    }
}
