<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_criscell";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die(json_encode(["sucesso" => false, "mensagem" => "Erro de conexão com o banco de dados: " . $e->getMessage()]));
}
?>