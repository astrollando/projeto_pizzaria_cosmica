<?php include 'conexao.php'; ?>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_STRING);
    $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_STRING);
    $endereco = filter_input(INPUT_POST, 'endereco', FILTER_SANITIZE_STRING);
    $pagamento = filter_input(INPUT_POST, 'pagamento', FILTER_SANITIZE_STRING);

    $pizzas_selecionadas = [];
    if (isset($_POST['pizzas']) && is_array($_POST['pizzas'])) {
        foreach ($_POST['pizzas'] as $nome_pizza => $dados_pizza) {
            if (isset($dados_pizza['selecionada'])) {
                $quantidade = filter_var($dados_pizza['qtd'], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
                if ($quantidade > 0) {
                    $pizzas_selecionadas[ucfirst($nome_pizza)] = $quantidade;
                }
            }
        }
    }

    if (empty($pizzas_selecionadas) || empty($nome) || empty($telefone) || empty($endereco)) {
        echo "<h1>Erro!</h1>";
        echo "<p>Por favor, selecione pelo menos uma pizza e preencha todos os seus dados.</p>";
        echo "<a href='pedido.php'>Voltar para o formulário</a>";
        exit; 
    }

    $mensagem_pedido = "Novo Pedido de Pizza!\n\n";
    $mensagem_pedido .= "==================================\n";
    $mensagem_pedido .= "DADOS DO CLIENTE:\n";
    $mensagem_pedido .= "Nome: " . $nome . "\n";
    $mensagem_pedido .= "Telefone: " . $telefone . "\n";
    $mensagem_pedido .= "Endereço: " . $endereco . "\n";
    $mensagem_pedido .= "Forma de Pagamento: " . ucfirst($pagamento) . "\n\n";

    $mensagem_pedido .= "==================================\n";
    $mensagem_pedido .= "ITENS DO PEDIDO:\n";
    foreach ($pizzas_selecionadas as $pizza => $qtd) {
        $mensagem_pedido .= "- " . $qtd . "x Pizza de " . $pizza . "\n";
    }
    $mensagem_pedido .= "==================================\n";
    $mensagem_pedido .= "Pedido recebido em: " . date("d/m/Y H:i:s") . "\n";


    $destinatario = "fabriciolopes0612@gmail.com"; 
    $assunto = "Novo Pedido de Pizza - Cliente: " . $nome;
    $headers = "From: fabriciolemmerlopes@gmail.com"; 

    
    if (mail($destinatario, $assunto, $mensagem_pedido, $headers)) {
        echo "<html><head><title>Pedido Confirmado</title><style>body{font-family: Arial, sans-serif; text-align: center; margin-top: 50px;} .success-box{display: inline-block; padding: 40px; border: 2px solid #5cb85c; border-radius: 10px; background-color: #f0fff0;}</style></head><body>";
        echo "<div class='success-box'>";
        echo "<h1>Obrigado, " . htmlspecialchars($nome) . "!</h1>";
        echo "<p>Seu pedido foi recebido com sucesso e já está sendo preparado.</p>";
        echo "<p>Em breve, um de nossos entregadores chegará ao seu endereço.</p>";
        echo "<a href='pedido.php'>Fazer um novo pedido</a>";
        echo "</div>";
        echo "</body></html>";
    } else {
        echo "<h1>Desculpe, ocorreu um erro.</h1>";
        echo "<p>Não foi possível processar seu pedido no momento. Por favor, tente novamente ou entre em contato por telefone.</p>";
    }

} else {
    header("Location: pedido.php");
    exit();
}
?>