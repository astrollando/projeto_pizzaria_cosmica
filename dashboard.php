<?php
session_start();
if (!isset($_SESSION['usuario_id']) || $_SESSION['usuario_tipo'] != 'admin') {
    header('Location: login_admin.php');
    exit();
}

require_once 'conexao.php';

$stmt = $pdo->query("SELECT id, nome, email, cpf FROM cliente ORDER BY nome ASC");
$clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    </head>
<body>
    <div class="dashboard-container">
        <hr>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Data de Cadastro</th>
                    <th>Ações</th> </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $cliente): ?>
                    <tr>
                        <td><?= htmlspecialchars($cliente['id']) ?></td>
                        <td><?= htmlspecialchars($cliente['nome']) ?></td>
                        <td><?= htmlspecialchars($cliente['email']) ?></td>
                        <td><?= htmlspecialchars($cliente['cpf']) ?></td>
                        
                        <td>
                            <a href="editar.php?id=<?= $cliente['id'] ?>">Editar</a>
                            
                            <a href="excluir.php?id=<?= $cliente['id'] ?>" 
                               onclick="return confirm('Tem certeza que deseja excluir este cliente? Esta ação não pode ser desfeita.');"
                               style="color: red; margin-left: 10px;">
                               Excluir
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<footer><a href="logout_admin.php">Sair</a></footer>