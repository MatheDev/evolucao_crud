<?php
require_once 'conn.php';

include __DIR__ . '/helpers/functions.php';
// print_r($_POST);

// Sanitizando dados de entrada
$placa = sanitizar($_POST['placa']);
$marca = sanitizar($_POST['marca']);
$modelo = sanitizar($_POST['modelo']);
$cor = sanitizar($_POST['cor']);
$ano = sanitizar($_POST['ano']);

// validando valores vazios
if (empty($placa) || empty($marca) || empty($modelo) || empty($cor)) {
    die("Erro dados inválidos");
} else {
    // query para inserir dados na tabela carros (crud1)
    $sql = "INSERT INTO public.carros(placa,marca,modelo,cor,ano) VALUES ($1, $2, $3, $4, $5)";

    // execução dos parâmetros 
    $result_sql = pg_query_params($conection, 
                                $sql,
                                [$placa, $marca, $modelo, $cor, $ano],
                                );

    // tratando erro ou sucesso
    if (!$result_sql) {
         echo "Erro: " . pg_last_error($conection);
         exit;
    } else {
        echo "Dados cadastrados com sucesso";
    }

    
}


