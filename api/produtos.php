<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/conexao.php";

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        try {
            $sql = "SELECT p.*, f.razao_social as fornecedor_nome FROM produtos p LEFT JOIN fornecedores f ON p.fornecedor_id = f.id ORDER BY p.nome ASC";
            $stmt = $pdo->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data["nome"]) || empty($data["categoria"]) || empty($data["lote"]) || empty($data["validade"])) {
            http_response_code(400);
            echo json_encode(["message" => "Preencha todos os campos obrigatórios."]);
            break;
        }
        try {
            if (!empty($data["id"])) {
                $sql = "UPDATE produtos SET nome = :nome, categoria = :categoria, lote = :lote, validade = :validade, quantidade = :quantidade, preco = :preco, fornecedor_id = :fornecedor_id WHERE id = :id";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ":id" => $data["id"],
                    ":nome" => $data["nome"],
                    ":categoria" => $data["categoria"],
                    ":lote" => $data["lote"],
                    ":validade" => $data["validade"],
                    ":quantidade" => $data["quantidade"],
                    ":preco" => $data["preco"],
                    ":fornecedor_id" => $data["fornecedor_id"]
                ]);
                echo json_encode(["status" => true, "message" => "Produto atualizado com sucesso!"]);
            } else {
                $sql = "INSERT INTO produtos (nome, categoria, lote, validade, quantidade, preco, fornecedor_id) VALUES (:nome, :categoria, :lote, :validade, :quantidade, :preco, :fornecedor_id)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ":nome" => $data["nome"],
                    ":categoria" => $data["categoria"],
                    ":lote" => $data["lote"],
                    ":validade" => $data["validade"],
                    ":quantidade" => $data["quantidade"] ?? 0,
                    ":preco" => $data["preco"] ?? 0.0,
                    ":fornecedor_id" => $data["fornecedor_id"]
                ]);
                echo json_encode(["status" => true, "id" => $pdo->lastInsertId(), "message" => "Produto criado com sucesso!"]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;
}