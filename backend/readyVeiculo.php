<?php
require_once  __DIR__ .  '/conn.php';

include __DIR__ . '/helpers/functions.php';

$sql = 'SELECT * FROM public.carros'; // query armazenada na variável


$result_sql = pg_query($conection, $sql); // executa a query

// tratando o erro ou o sucesso
if (!$result_sql) {
    echo "Erro " . pg_last_error($conection);
    exit;
}

$carros = pg_fetch_all($result_sql); // busca os registros da tabela

$_SESSION['readyCarros'] = $carros; // guarda os dados na sessão para serem exibidos pelo frontend
