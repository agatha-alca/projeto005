<?php

//Parâmetros de conexão (ajuste conforme necessário)
$servidor = "localhost";
$usuario = "root"; //Padrão para embientes de desenvolvimento (XAMPP/WAMP)
$senha = ""; //Padrão para ambientes de desenvolvimento
$banco = "bd_receitas";

//Criando a conexão com a APY mysqli
$conn = new mysqli($servidor, $usuario, $senha, $banco);

//Verificando se houve erro na conexão
if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

//Opcional: definir a codificação UTF-8
$conn->set_charset("utf8");
?>