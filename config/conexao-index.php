<?php
// Configurações do Banco de Dados
// Se estiver usando XAMPP localmente, o host geralmente é 'localhost' e o user é 'root'
$host = "localhost"; 
$db   = "Exemplo"; // O nome do banco de dados que você criou no MySQL
$user = "root";   // Seu usuário do banco de dados
$pass = "";       // Sua senha do banco de dados (deixe vazio se for o padrão do XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
