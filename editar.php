<?php

session_start();


include_once('cliente.php');
$cliente = new Cliente("db_cliente", "localhost", "root", "");


if (!isset($_GET['id'])) {
    echo "ID do cliente não informado.";
    exit();
}

$id = $_GET['id'];
$dados = $cliente->buscarCliente($id);


if (!$dados) {
    echo "Cliente não encontrado.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Cliente</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5" style="max-width: 600px;">
    <h2 class="mb-4 text-center">✏️ Editar Cliente: <?= htmlspecialchars($dados['nome']) ?></h2>

    <form action="salvar_cliente.php" method="POST">
      
      <input type="hidden" name="id" value="<?= htmlspecialchars($dados['id']) ?>">

      <div class="mb-3">
        <label for="nome" class="form-label">Nome</label>
        <input type="text" id="nome" name="nome" class="form-control" value="<?= htmlspecialchars($dados['nome']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($dados['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="cpf" class="form-label">CPF</label>
        <input type="text" id="cpf" name="cpf" class="form-control" value="<?= htmlspecialchars($dados['cpf']) ?>" required>
      </div>

      <div class="d-flex justify-content-between mt-4">
        <a href="dashboard.php" class="btn btn-secondary">⬅️ Voltar</a>
        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
      </div>
    </form>
  </div>
</body>
</html>