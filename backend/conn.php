<?php

$server = "localhost";
$user = "postgres";
$password = "root";
$port = "5432";

$info_string =  "host=$server port=$port dbname=crud1 user=$user password=$password";

$conection = pg_connect($info_string) or 
die ("Não foi possível conectar ao banco");
echo "Conectado com sucesso!";

pg_query($conection, "SET search_path TO public;");

// pg_close($conection) or die ("Não foi possível desconectar");
// echo "Desconectado com sucesso";
