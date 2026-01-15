<?php
session_start();
require "conexao.php";

// Coleta e sanitiza os dados do formulário
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validações
if (empty($username) || empty($password)) {
    header("Location: cadastro.php?erro=empty");
    exit;
}

// Verifica se o nome de usuário é muito longo
if (mb_strlen($username) > 100) {
    header("Location: cadastro.php?erro=invalid");
    exit;
}

// Verifica se o nome de usuário já existe
try {

    $sql = "SELECT id FROM usuarios WHERE login = :login";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':login' => $username]);

    if ($stmt->fetch(PDO::FETCH_ASSOC)) {
        header("Location: cadastro.php?erro=exists");
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO usuarios (login, senha) VALUES (:login, :senha)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':login' => $username, ':senha' => $hash]);

    $_SESSION['id'] = $pdo->lastInsertId();
    $_SESSION['login'] = $username;

    header("Location: index/index.php?registrado=1"); // Coloque o local correto aqui
    exit;

} catch (PDOException $e) {
    error_log('Erro de registro: ' . $e->getMessage());
    header("Location: cadastro.php?erro=server"); // Redireciona em caso de erro no servidor
    exit;
}
