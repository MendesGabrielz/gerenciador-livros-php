<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cadastro.css">
    <title>Cadastro</title>
</head>
<body>
<div class="register-container">

    <h1>Cadastro</h1>

    <?php if (isset($_GET['erro'])): ?>
        <?php if ($_GET['erro'] === 'exists'): ?>
            <p class="form-message error">Nome de usuário já existe.</p>
        <?php elseif ($_GET['erro'] === 'empty'): ?>
            <p class="form-message error">Por favor, preencha todos os campos.</p>
        <?php elseif ($_GET['erro'] === 'invalid'): ?>
            <p class="form-message error">Nome de usuário inválido.</p>
        <?php else: ?>
            <p class="form-message error">Ocorreu um erro inesperado. Tente novamente mais tarde.</p>
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['registrado'])): ?>
        <p class="form-message success">Cadastro realizado com sucesso — você já está logado.</p>
    <?php endif; ?>

    <form action="registrador.php" method="post">

        <input type="text" name="username" placeholder="Nome de usuário" required>

        <input type="password" name="password" placeholder="Senha" required>

        <button type="submit">Registrar</button>

    </form>

</div>

</body>
</html>