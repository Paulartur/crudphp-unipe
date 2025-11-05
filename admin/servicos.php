<?php
include("config.inc.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Serviços - Administração</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <div class="container">
        <h1 class="mb-4">Listagem de Serviços</h1>
        <a href="servicos-form.php" class="btn btn-success mb-3">+ Cadastrar Novo Serviço</a>
        <hr>
        <?php
        $sql = "SELECT * FROM servicos ORDER BY id DESC";
        $resultado = mysqli_query($conexao, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo "<table class='table table-bordered table-striped'>";
            echo "<thead class='table-primary'>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Descrição</th>
                        <th>Preço (R$)</th>
                        <th>Ações</th>
                    </tr>
                  </thead>
                  <tbody>";

            while ($linha = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>".$linha['id']."</td>";
                echo "<td>".$linha['nome']."</td>";
                echo "<td>".$linha['descricao']."</td>";
                echo "<td>".number_format($linha['preco'], 2, ',', '.')."</td>";
                echo "<td>
                        <a href='servicos-form-alterar.php?id=".$linha['id']."' class='btn btn-warning btn-sm'>Editar</a>
                        <a href='servicos-excluir.php?id=".$linha['id']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Excluir este serviço?')\">Excluir</a>
                      </td>";
                echo "</tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-info'>Nenhum serviço cadastrado no momento.</div>";
        }
        ?>
        <a href="../index.php" class="btn btn-secondary mt-3">Voltar ao site</a>
    </div>
</body>
</html>
