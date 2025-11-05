<?php
require_once "admin/config.inc.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = mysqli_real_escape_string($conexao, $_POST['nome']);
    $email = mysqli_real_escape_string($conexao, $_POST['email']);
    $mensagem = mysqli_real_escape_string($conexao, $_POST['mensagem']);

    $sql = "INSERT INTO fale_conosco (nome, email, mensagem)
            VALUES ('$nome', '$email', '$mensagem')";

    if (mysqli_query($conexao, $sql)) {
        echo "<h2>Mensagem enviada com sucesso!</h2>";
        echo "<p>Obrigado, <b>$nome</b>. Entraremos em contato pelo e-mail <b>$email</b>.</p>";
    } else {
        echo "<h2>Erro ao enviar mensagem: " . mysqli_error($conexao) . "</h2>";
    }
} else {
    echo "<h2>Acesso inválido.</h2>";
}
?>
