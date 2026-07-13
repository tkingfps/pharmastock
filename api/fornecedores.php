<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/conexao.php";

$method = $_SERVER["REQUEST_METHOD"];

switch ($method) {
    case "GET":
        try {
            $stmt = $pdo->query("SELECT * FROM fornecedores ORDER BY razao_social ASC");
            echo json_encode($stmt->fetchAll());
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        if (empty($data["razao_social"]) || empty($data["cnpj"])) {
            http_response_code(400);
            echo json_encode(["message" => "Dados incompletos"]);
            break;
        }
        try {
            if (!empty($data["id"])) {
                $sql = "UPDATE fornecedores SET razao_social = ?, cnpj = ?, email = ?, telefone = ? WHERE id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$data["razao_social"], $data["cnpj"], $data["email"], $data["telefone"], $data["id"]]);
                echo json_encode(["status" => true, "message" => "Fornecedor atualizado!"]);
            } else {
                $sql = "INSERT INTO fornecedores (razao_social, cnpj, email, telefone) VALUES (?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$data["razao_social"], $data["cnpj"], $data["email"], $data["telefone"]]);
                echo json_encode(["status" => true, "id" => $pdo->lastInsertId()]);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
        break;
}