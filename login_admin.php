<?php
            session_start();
            if (isset($_SESSION['erro_login'])) {
                echo '<p class="erro-login">' . $_SESSION['erro_login'] . '</p>';
                unset($_SESSION['erro_login']); 
            }
        ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login do Administrador</title>
    <link rel="stylesheet" href="css/style.css"> <style>
        .login-container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        .erro-login { color: red; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>Acesso Administrativo</h1>

        <form action="processar_login.php" method="POST">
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
    </div>
</body>
</html>