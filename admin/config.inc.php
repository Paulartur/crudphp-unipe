<?php

$conexao = mysqli_connect("localhost", "root", "", "cadastro");

if (!$conexao) {
    die("<h2>Erro ao conectar ao banco de dados: " . mysqli_connect_error() . "</h2>");
}

mysqli_set_charset($conexao, "utf8mb4");
?>

