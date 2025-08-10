<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="css/style_2.css">
</head>
<body>
    
    <div class="header">
        <br><h1 class="header-title">Bem-vindo(a) a Pizza Cósmica <br><br><img src="images/logo.png" alt="Logo Pizza Cósmica" width="150" height="150"></h1>
        <br>
        <nav class="nav">
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="cardapio.php">Cardápio</a></li>
                <li><a href="pedido.php">Pedido</a></li>
                <li><a href="cadastro.php">Cadastrar-se</a></li>
            </ul>
        </nav>
        <br>
    </div>
        <div class="content">
        <div class="cardCardapio">
            <div class="topCard">
                <h2 class="title">Cardápio</h2>
            </div>
            <div class="mediaCardCardapio"></div>
            <br>
            <div class="bottomCard">
                <span class="bottomText">Clique no botão abaixo para ver o nosso cardápio</span>
                <br><br>
                <a href="cardapio.php" class="buttonCardapio">Ver Cardápio</a>
            </div>
        </div>
        <br>
        <div class="content">
        <div class="cardPedido">
            <div class="topCard">
                <h2 class="title">Pedido</h2>
            </div>
            <div class="mediaCardPedido"></div>
            <br>
            <div class="bottomCard">
                <span class="bottomText">Clique no botão abaixo para fazer o seu pedido</span>
                <br><br>
                <a href="pedido.php" class="buttonPedido">Fazer Pedido</a>
            </div>
        </div>
        </div>
        </div>

        <footer>
            <p>&copy; 2025 Pizzaria Cósmica. Todos os direitos reservados.</p>
            <a href="login_admin.php" style="color: #aaa; text-decoration: none;">&copy;</a>
        </footer>
        
    
</body>
</html>