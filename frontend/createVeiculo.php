<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Simples de veículos</title>
</head>
<body>
    <form action="../backend/createVeiculo.php" method="POST">
        <!-- Placa -->
        <div class="containerLabel">
            <label for="placa">Placa: </label>
            <input type="text" name="placa" id="placa">
        </div>
        <!-- Marca -->
        <div class="containerLabel">
            <label for="placa">Marca: </label>
            <input type="text" name="marca" id="marca">
        </div>
        <!-- Modelo -->
        <div class="containerLabel">
            <label for="placa">Modelo: </label>
            <input type="text" name="modelo" id="modelo">
        </div>
        <!-- Cor -->
        <div class="containerLabel">
            <label for="placa">Cor: </label>
            <input type="text" name="cor" id="cor">
        </div>
        <!-- Ano -->
        <div class="containerLabel">
            <label for="placa">Ano: </label>
            <input type="text" name="ano" id="ano">
        </div>

        <div class="containerButtons">
            <button type="submit" id="btnCadastro">Cadastrar Veículo</button>
        </div>
    </form>
</body>
</html>