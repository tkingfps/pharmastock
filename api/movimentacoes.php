<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/conexao.php";

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        try {
            $sql = "SELECT m.*, p.nome as produto_nome, p.lote as produto_lote FROM movimentacoes m JOIN produtos p ON m.produto_id = p.id ORDER BY m.data_movimento DESC";
            $stmt = $pdo->query($sql);
            echo json_encode($stmt->fetchAll());
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("SELECT quantidade FROM produtos WHERE id = ?");
            $stmt->execute([$data["produto_id"]]);
            $prod = $stmt->fetch();

            if (!$prod) throw new Exception("Produto inexistente");

            $nova_quantidade = $prod["quantidade"];
            if ($data["tipo"] === "Entrada") {
                $nova_quantidade += $data["quantidade"];
            } else {
                if ($prod["quantidade"] < $data["quantidade"]) {
                    throw new Exception("Estoque insuficiente para esta saída");
                }
                $nova_quantidade -= $data["quantidade"];
            }

            $update = $pdo->prepare("UPDATE produtos SET quantidade = ? WHERE id = ?");
            $update->execute([$nova_quantidade, $data["produto_id"]]);

            $log = $pdo->prepare("INSERT INTO movimentacoes (produto_id, tipo, quantidade, operador, justificativa) VALUES (?, ?, ?, ?, ?)");
            $log->execute([$data["produto_id"], $data["tipo"], $data["quantidade"], $data["operador"], $data["justificativa"]]);

            $pdo->commit();
            echo json_encode(["status" => true, "message" => "Movimentacao registrada!"]);
        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(400);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;
}