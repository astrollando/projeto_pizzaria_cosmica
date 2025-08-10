<?php
session_start();
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha_digitada = $_POST['senha'];

    $sql = "SELECT id, nome, senha, tipo FROM cliente WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha_digitada, $usuario['senha'])) {
        
        if ($usuario['tipo'] == 'admin') {
            
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            header('Location: dashboard.php');
            exit();

        } else {
            $_SESSION['erro_login'] = "Acesso negado. Esta área é apenas para administradores.";
            header('Location: login_admin.php');
            exit();
        }

    } else {
        $_SESSION['erro_login'] = "Email ou senha inválidos.";
        header('Location: login_admin.php');
        exit();
    }
}
?>