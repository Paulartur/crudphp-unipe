<?php
include("config.inc.php");
$id = $_GET['id'];
$sql = "SELECT * FROM servicos WHERE id = $id";
$resultado = mysqli_query($conexao, $sql);
$dados = mysqli_fetch_assoc($resultado);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Alterar Serviço</title>
</head>
<body>
    <h1>Editar Serviço</h1>
    <form method="post" action="servicos-alterar.php">
        <input type="hidden" name="id" value="<?php echo $dados['id']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo $dados['nome']; ?>" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4" cols="40"><?php echo $dados['descricao']; ?></textarea><br><br>

        <label>Preço (R$):</label><br>
        <input type="number" step="0.01" name="preco" value="<?php echo $dados['preco']; ?>" required><br><br>

        <input type="submit" value="Salvar Alterações">
    </form>
    <p><a href="servicos.php">Voltar</a></p>
</body>
</html>