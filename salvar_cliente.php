<?php
session_start();
require_once 'conexao.php';

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    die("Acesso negado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $cpf = $_POST['cpf'];

    try {
        $sql = "UPDATE cliente SET nome = ?, email = ?, cpf = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $cpf, $id]);

        header('Location: dashboard.php');
        exit(); 

    } catch (PDOException $e) {
        die("Erro ao atualizar o cliente: " . $e->getMessage());
    }

} else {
    header('Location: dashboard.php');
    exit();
}
?>