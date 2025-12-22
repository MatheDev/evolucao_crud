<?php 
session_start(); // iniciando a sessão

require_once __DIR__ . '/../backend/readyVeiculo.php';
require_once __DIR__ . '/../backend/conn.php';

$carros = $_SESSION['readyCarros'] ?? []; // recebe o valor o indice readyCarros, se estiver vazio atribui um valor vazio

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de carros</title>
</head>
<body>
    <?php 
        echo "<pre>";
        print_r($carros);
        echo "</pre>";
    ?>
</body>
</html>