<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Document</title>
</head>
<body>

<div class="login-container">

    <h1>Entrar</h1>

    <?php if (isset($_GET['erro'])): ?>
        <?php if ($_GET['erro'] === 'empty'): ?>
            <p class="form-message error">Preencha usuário e senha.</p>
        <?php elseif ($_GET['erro'] === 'invalid'): ?>
            <p class="form-message error">Usuário ou senha incorretos.</p>
        <?php else: ?>
            <p class="form-message error">Erro no servidor. Tente novamente.</p>
        <?php endif; ?>
    <?php endif; ?>

    <form action="autenticador.php" method="post">

        <input type="text" name="username" placeholder="Nome de usuário" required>

        <input type="password" name="password" placeholder="Senha" required>

        <button type="submit">Entrar</button>

    </form>

</div>

<?php
session_start();
?>

    
</body>
</html>