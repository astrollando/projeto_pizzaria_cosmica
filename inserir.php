<?php
session_start();
require_once 'conexao.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (empty($nome) || empty($email) || empty($cpf) || empty($senha)) {
        die("Erro: Todos os campos são obrigatórios.");
    }

    if ($senha !== $confirma_senha) {
        die("Erro: As senhas não coincidem.");
    }
    
    $stmt_check = $pdo->prepare("SELECT id FROM cliente WHERE email = ? OR cpf = ?");
    $stmt_check->execute([$email, $cpf]);
    if ($stmt_check->rowCount() > 0) {
        die("Erro: E-mail ou CPF já cadastrado.");
    }


    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);


    try {
        $sql = "INSERT INTO cliente (nome, email, cpf, senha, tipo) VALUES (?, ?, ?, ?, 'cliente')";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([$nome, $email, $cpf, $senha_hash]);

        $_SESSION['sucesso_cadastro'] = "Cadastro realizado com sucesso! Faça o login.";
        header('Location: login.php');
        exit();

    } catch (PDOException $e) {
        die("Erro ao cadastrar no banco de dados: " . $e->getMessage());
    }
}
?>