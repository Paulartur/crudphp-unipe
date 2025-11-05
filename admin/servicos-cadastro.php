<?php
include("config.inc.php");
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$sql = "INSERT INTO servicos (nome, descricao, preco) VALUES ('$nome', '$descricao', '$preco')";
$resultado = mysqli_query($conexao, $sql);
if ($resultado) {
    echo "<h2>Serviço cadastrado com sucesso!</h2>";
} else {
    echo "<h2>Erro ao cadastrar serviço.</h2>";
}
echo "<a href='servicos.php'>Voltar</a>";
?>