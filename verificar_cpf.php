<?php

require_once 'conexao.php';

header('Content-Type: application/json');

if (isset($_POST['cpf'])) {
    
    $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']);
    $sql = "SELECT id FROM clientes WHERE cpf = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cpf]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['existe' => true]);
    } else {
        echo json_encode(['existe' => false]);
    }

} else {
    echo json_encode(['existe' => false, 'erro' => 'CPF não informado.']);
}