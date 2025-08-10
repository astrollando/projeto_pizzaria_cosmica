<?php 
session_start();
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $cliente_id = null;

    if (isset($_SESSION['usuario_id'])) {
        $cliente_id = $_SESSION['usuario_id'];
    } else {
        $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
        $stmt = $pdo->prepare("SELECT id FROM cliente WHERE cpf = ?");
        $stmt->execute([$cpf]);
        if ($stmt->rowCount() > 0) {
            $cliente = $stmt->fetch(PDO::FETCH_ASSOC);
            $cliente_id = $cliente['id'];
        } else {
            $_SESSION['erro_pedido'] = "CPF não encontrado. Por favor, cadastre-se antes.";
            $_SESSION['dados_form'] = $_POST;
            header('Location: pedido.php');
            exit();
        }
    }

    $valor_total = 45.50; 
    $forma_pagamento = $_POST['pagamento'];

    try {
        $sql = "INSERT INTO pedidos (cliente_id, valor_total, forma_pagamento) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$cliente_id, $valor_total, $forma_pagamento]);

        echo "Pedido realizado com sucesso!";
    } catch (PDOException $e) {
        die("Erro ao registrar o pedido: " . $e->getMessage());
    }
}
?>
<br><br>
<button type="button" onclick="window.location.href='index.php'">Voltar</button>