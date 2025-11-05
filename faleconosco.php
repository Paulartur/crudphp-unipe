<?php echo "<h1>Fale conosco</h1>"; ?>

<form action="action_page.php" method="post">
    <div class="mb-3">
        <label for="nome" class="form-label">Nome:</label>
        <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="Seu email" required>
    </div>

    <div class="mb-3">
        <label for="mensagem" class="form-label">Mensagem:</label>
        <textarea class="form-control" id="mensagem" name="mensagem" rows="4" placeholder="Digite sua mensagem..."></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enviar</button>
</form>
