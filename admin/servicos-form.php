<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Serviço</title>
</head>
<body>
    <h1>Cadastrar Novo Serviço</h1>
    <form method="post" action="servicos-cadastro.php">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4" cols="40"></textarea><br><br>

        <label>Preço (R$):</label><br>
        <input type="number" step="0.01" name="preco" required><br><br>

        <input type="submit" value="Cadastrar">
    </form>
    <p><a href="servicos.php">Voltar</a></p>
</body>
</html>