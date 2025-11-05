<?php
include("config.inc.php");
$id = $_POST['id'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$sql = "UPDATE servicos SET nome='$nome', descricao='$descricao', preco='$preco' WHERE id=$id";
$resultado = mysqli_query($conexao, $sql);
if ($resultado) {
    echo "<h2>Serviço atualizado com sucesso!</h2>";
} else {
    echo "<h2>Erro ao atualizar serviço.</h2>";
}
echo "<a href='servicos.php'>Voltar</a>";
?>