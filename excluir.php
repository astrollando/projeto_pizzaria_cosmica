<?php
session_start();

if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    http_response_code(403); 
    die("Acesso negado. Você não tem permissão para executar esta ação.");
}

require_once 'conexao.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id_cliente = intval($_GET['id']);

try {
    $pdo->beginTransaction();

    $sql_pedidos = "DELETE FROM pedidos WHERE cliente_id = ?";
    $stmt_pedidos = $pdo->prepare($sql_pedidos);
    $stmt_pedidos->execute([$id_cliente]);

    $sql_cliente = "DELETE FROM cliente WHERE id = ?";
    $stmt_cliente = $pdo->prepare($sql_cliente);
    $stmt_cliente->execute([$id_cliente]);

    $pdo->commit();

    $_SESSION['sucesso_acao'] = "Cliente e seus pedidos foram excluídos com sucesso!";

    header('Location: dashboard.php');
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();

    die("Erro ao excluir o cliente. Por favor, tente novamente. Detalhe do erro: " . $e->getMessage());
}
?>