<?php
include_once('conexao.php');

class Cliente {
    private $pdo;

    public function __construct($dbname, $host, $user, $senha) {
        try {
            $this->pdo = new PDO("mysql:dbname=$dbname;host=$host", $user, $senha);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Erro ao conectar com o banco de dados: " . $e->getMessage();
            exit();
        }
    }

    // Criar cliente
    public function inserirCliente($nome,$email, $cpf) {
        $sql = "INSERT INTO cliente (nome, email, cpf) VALUES (:n, :e, :c )";
        $cmd = $this->pdo->prepare($sql);
        $cmd->bindValue(":n", $nome);
        $cmd->bindValue(":e", $email);
        $cmd->bindValue(":c", $cpf);
      //  $cmd->bindValue(":d", $data_nasc);
        return $cmd->execute();
    }

    // Listar todos os clientes
    public function listarClientes() {
        $cmd = $this->pdo->query("SELECT * FROM cliente ORDER BY nome");
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    // Buscar cliente por ID
    public function buscarCliente($id) {
        $cmd = $this->pdo->prepare("SELECT * FROM cliente WHERE id = :i");
        $cmd->bindValue(":i", $id);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    // Atualizar cliente
    public function atualizarCliente($id, $nome, $email, $cpf) {
        $sql = "UPDATE cliente SET nome = :n, email = :e, cpf = :c WHERE id = :i";
        $cmd = $this->pdo->prepare($sql);
        $cmd->bindValue(":n", $nome);
        $cmd->bindValue(":e", $email);
        $cmd->bindValue(":c", $cpf);
        $cmd->bindValue(":i", $id);
        return $cmd->execute();
    }

    // Deletar cliente
    public function deletarCliente($id) {
        $cmd = $this->pdo->prepare("DELETE FROM cliente WHERE id = :i");
        $cmd->bindValue(":i", $id);
        return $cmd->execute();
    }
}