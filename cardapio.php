<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cardápio - Pizza Cósmica</title>
    <link rel="stylesheet" href="css/style_2.css">
</head>
<body class="body">
    
    <div class="header">
        <br><h1 class="header-title">Bem-vindo(a) a Pizza Cósmica <br><br><img src="images/logo.png" alt="Logo Pizza Cósmica" width="150" height="150"></h1>
        <br>
        <nav class="nav">
            <ul>
                <li><a href="index.php">Início</a></li>
                <li><a href="cardapio.php" class="active">Cardápio</a></li>
                <li><a href="pedido.php">Pedido</a></li>
                <li><a href="cadastro.php">Cadastrar-se</a></li>
            </ul>
        </nav>
        <br>
    </div>
    
    <div class="content">
        <h2 class="page-title">Nosso Cardápio Cósmico</h2>
        
        <div class="menu-grid">

            <div class="pizza-card">
                <div class="pizza-image" id="img-calabresa"></div>
                <div class="pizza-info">
                    <h3>Pizza de Calabresa</h3>
                    <p>Clássica e irresistível. Molho de tomate fresco, mussarela derretida, rodelas de linguiça calabresa e cebola.</p>
                </div>
            </div>

            <div class="pizza-card">
                <div class="pizza-image" id="img-frango-catupiry"></div>
                <div class="pizza-info">
                    <h3>Pizza de Frango com Catupiry</h3>
                    <p>A combinação preferida do Brasil! Peito de frango desfiado e temperado, coberto com o autêntico requeijão Catupiry.</p>
                </div>
            </div>

            <div class="pizza-card">
                <div class="pizza-image" id="img-portuguesa"></div>
                <div class="pizza-info">
                    <h3>Pizza de Portuguesa</h3>
                    <p>Uma pizza completa! Presunto, mussarela, ovo cozido, cebola, pimentão, azeitonas e um fio de azeite.</p>
                </div>
            </div>

        </div>
    </div>

</body>
</html>