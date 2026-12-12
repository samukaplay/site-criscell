<?php
header("Content-Type: application/json; charset=UTF-8");
require_once "conexao.php";

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

switch ($acao) {
    case 'listar_servicos':
        $stmt = $pdo->query("SELECT * FROM servicos ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'cadastrar_servico':
        $cliente = $_POST['cliente'] ?? '';
        $modelo = $_POST['modelo'] ?? '';
        $defeito = $_POST['defeito'] ?? '';
        $valor = $_POST['valor'] ?? 0;
        $status = $_POST['status'] ?? 'Pendente';

        if (!empty($cliente) && !empty($modelo)) {
            $stmt = $pdo->prepare("INSERT INTO servicos (cliente, modelo, defeito, valor, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$cliente, $modelo, $defeito, $valor, $status]);
            echo json_encode(["sucesso" => true, "id" => $pdo->lastInsertId()]);
        } else {
            echo json_encode(["sucesso" => false, "mensagem" => "Preencha os campos obrigatórios."]);
        }
        break;

    case 'excluir_servico':
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM servicos WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["sucesso" => true]);
        }
        break;

    case 'listar_produtos':
        $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
        echo json_encode($stmt->fetchAll());
        break;

    case 'cadastrar_produto':
        $nome = $_POST['nome'] ?? '';
        $categoria = $_POST['categoria'] ?? '';
        $preco = $_POST['preco'] ?? 0;
        $descricao = $_POST['descricao'] ?? '';
        $estoque = $_POST['estoque'] ?? 1;

        if (!empty($nome) && $preco > 0) {
            $stmt = $pdo->prepare("INSERT INTO produtos (nome, categoria, preco, descricao, estoque) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nome, $categoria, $preco, $descricao, $estoque]);
            echo json_encode(["sucesso" => true, "id" => $pdo->lastInsertId()]);
        } else {
            echo json_encode(["sucesso" => false, "mensagem" => "Preencha o nome e um preço válido."]);
        }
        break;

    case 'excluir_produto':
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["sucesso" => true]);
        }
        break;

    default:
        echo json_encode(["sucesso" => false, "mensagem" => "Ação inválida."]);
        break;
}
?>