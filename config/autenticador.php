<?php

session_start();
require "conexao.php";

$login = trim($_POST['username'] ?? '');
$senha = $_POST['password'] ?? '';

if (empty($login) || empty($senha)) {
    header("Location: ../login.php?erro=empty");
    exit;
}

try {

    $createSql = "CREATE TABLE IF NOT EXISTS `usuarios` (
      `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
      `login` VARCHAR(100) NOT NULL UNIQUE,
      `senha` VARCHAR(255) NOT NULL,
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $pdo->exec($createSql);

    $sql = "SELECT * FROM usuarios WHERE login = :login";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':login', $login);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario['senha'])) {

        $_SESSION['id'] = $usuario['id'];
        $_SESSION['login'] = $usuario['login'];

        header("Location: index/index.php");
        exit;

    } else {
        header("Location: ../login.php?erro=invalid");
        exit;
    }

} catch (PDOException $e) {
    error_log('Erro ao autenticar: ' . $e->getMessage());
    header("Location: ../login.php?erro=server");
    exit;
}
?>