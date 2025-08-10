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
        
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_tipo'] = $usuario['tipo']; 
        
        header('Location: pedido.php');
        exit();

    } else {
        $_SESSION['erro_login'] = "Email ou senha inválidos.";
        header('Location: login.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Pizzaria Cósmica</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .login-container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        .caixa-erro { background-color: #ffdddd; border: 1px solid #f44336; color: #f44336; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .caixa-sucesso { background-color: #ddffdd; border: 1px solid #4CAF50; color: #4CAF50; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Login do Cliente</h1>
        
        <?php
            if (isset($_SESSION['erro_login'])) {
                echo '<p class="caixa-erro">' . htmlspecialchars($_SESSION['erro_login']) . '</p>';
                unset($_SESSION['erro_login']);
            }
            if (isset($_SESSION['sucesso_cadastro'])) {
                echo '<p class="caixa-sucesso">' . htmlspecialchars($_SESSION['sucesso_cadastro']) . '</p>';
                unset($_SESSION['sucesso_cadastro']);
            }
        ?>

        <form action="processar_login_cliente.php" method="POST">
            <div>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <br>
            <div>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>
            <br>
            <button type="submit">Entrar</button>
            <button type="button" onclick="window.location.href='index.php'">Voltar</button>
        </form>
        <p style="margin-top: 15px;">Não tem uma conta? <a href="cadastro.php">Cadastre-se aqui</a>.</p>
    </div>
</body>
</html>