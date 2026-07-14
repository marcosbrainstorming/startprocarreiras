<?php
// config/database.php

$host = 'localhost';
$dbname = 'startprocarreiras';
$username = 'root'; // Padrão do XAMPP
$password = '';     // Padrão do XAMPP (vazio)

try {
    // Cria a conexão PDO com o charset correto para evitar problemas com acentos
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configura o PDO para lançar exceções em caso de erros de SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Configura o retorno padrão dos dados como array associativo
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Se a conexão falhar, exibe uma mensagem clara (útil para debugar no stand)
    die("Erro ao conectar ao banco de dados do StartPRO: " . $e->getMessage());
}