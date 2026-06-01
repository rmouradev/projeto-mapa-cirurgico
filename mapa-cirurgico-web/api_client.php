<?php
// api_client.php

define('BASE_URL', 'http://localhost:8080/api/agendamentos');

function obterMapaCirurgicoDoDia($data) {
    // Monta a URL com o parâmetro de data esperado pelo Spring Boot
    $url = BASE_URL . '/mapa?data=' . $data;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Timeout de 5 segundos

    $response = curl_exec($ch);
    
    if (curl_errno($ch)) {
        // Em caso de erro na conexão (ex: API Java desligada)
        return [];
    }

    // Transforma o JSON retornado pelo Java em um Array Associativo do PHP
    return json_decode($response, true);
}
// Busca as salas ativas para preencher o formulário
function obterSalasAtivas() {
    $url = 'http://localhost:8080/api/salas/ativas';
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    
    return json_decode($response, true) ?: [];
}

// Envia os dados do formulário para a API Java (POST)
function agendarCirurgia($dadosEmJson) {
    $url = BASE_URL; // http://localhost:8080/api/agendamentos
    $ch = curl_init($url);
    
    // Configura o cURL para fazer um POST com JSON
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $dadosEmJson);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($dadosEmJson)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE); // Captura o status da resposta (ex: 201 ou 400)
    
    return [
        'status' => $httpCode,
        'resposta' => $response
    ];
}
// Função para cadastrar um novo paciente no Java
function cadastrarPaciente($dadosEmJson) {
    $url = 'http://localhost:8080/api/pacientes';
    $ch = curl_init($url);
    
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $dadosEmJson);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Content-Length: ' . strlen($dadosEmJson)
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    return [
        'status' => $httpCode,
        'resposta' => $response
    ];
}
?>