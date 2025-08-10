<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido</title>
    <link rel="stylesheet" href="css/style_2.css">
    <style>
        .aviso-login-obrigatorio {
            text-align: center;
            margin: 40px auto;
            padding: 25px;
            max-width: 550px;
            border: 1px solid #ffc107;
            background-color: #fff3cd;
            border-radius: 8px;
            color: #856404;
        }
        .aviso-login-obrigatorio h3 {
            margin-top: 0;
        }
        .aviso-login-obrigatorio .links-acao a {
            display: inline-block;
            padding: 12px 25px;
            margin: 10px 5px 0 5px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .aviso-login-obrigatorio .links-acao a.cadastro {
            background-color: #28a745;
        }
    </style>
    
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
                
                <?php if (isset($_SESSION['usuario_id'])): ?>
                    <li><a href="minha_conta.php">Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?></a></li>
                    <li><a href="logout_cliente.php">Sair</a></li>
                <?php else: ?>
                    <li><a href="cadastro.php">Cadastrar-se</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <br>
    </div>

    <div class="container">

        <?php if (isset($_SESSION['usuario_id'])): ?>
            
            <h1>Faça seu Pedido!</h1>
            <div style="text-align: center; margin-bottom: 20px;">
                <p>Que bom te ver de novo, <strong><?= htmlspecialchars($_SESSION['usuario_nome']) ?></strong>! Escolha suas pizzas abaixo.</p>
            </div>
            <hr>
            
            <form action="processar_pedido.php" method="POST">
                <h2>Escolha suas Pizzas</h2>
                <div class="pizza-item">
                    <input type="checkbox" id="pizza_calabresa" name="pizzas[calabresa][selecionada]" value="sim">
                    <label for="pizza_calabresa">Calabresa - R$ 35,00</label>
                    <label for="qtd_calabresa">Qtd:</label>
                    <input type="number" id="qtd_calabresa" name="pizzas[calabresa][qtd]" min="1" value="1">
                </div>
                <div class="pizza-item">
                    <input type="checkbox" id="pizza_mussarela" name="pizzas[mussarela][selecionada]" value="sim">
                    <label for="pizza_mussarela">Portuguesa - R$ 32,00</label>
                    <label for="qtd_mussarela">Qtd:</label>
                    <input type="number" id="qtd_mussarela" name="pizzas[mussarela][qtd]" min="1" value="1">
                </div>
                <div class="pizza-item">
                    <input type="checkbox" id="pizza_frango" name="pizzas[frango][selecionada]" value="sim">
                    <label for="pizza_frango">Frango com Catupiry - R$ 40,00</label>
                    <label for="qtd_frango">Qtd:</label>
                    <input type="number" id="qtd_frango" name="pizzas[frango][qtd]" min="1" value="1">
                </div>

                <h2>Forma de Pagamento</h2>
                <div class="forma-pagamento">
                    <select name="pagamento" id="pagamento">
                        <option value="dinheiro">Dinheiro</option>
                        <option value="cartao_credito">Cartão de Crédito</option>
                        <option value="cartao_debito">Cartão de Débito</option>
                        <option value="pix">PIX</option>
                    </select>
                </div>
                
                <button type="submit">Finalizar Pedido</button>
            </form>
            
        <?php else: ?>

            <div class="aviso-login-obrigatorio">
                <h3>Acesso Restrito</h3>
                <p>Para fazer um pedido, você precisa primeiro acessar sua conta ou criar um novo cadastro.</p>
                <div class="links-acao">
                    <a href="login.php">Fazer Login</a>
                    <a href="cadastro.php" class="cadastro">Criar Conta</a>
                </div>
            </div>

        <?php endif; ?>
        
    </div>
</body>
</html>