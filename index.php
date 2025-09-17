<?php
session_start();
require_once __DIR__ . "/app/config/database.php";
require_once __DIR__ . "/app/controllers/DemandasController.php";

$controller = new DemandasController($pdo);
$acao = $_GET['acao'] ?? 'listar';

// Sempre responde em JSON
header("Content-Type: application/json; charset=utf-8");

switch ($acao) {

    case 'salvar':
        if ($_POST && isset($_SESSION['usuario_id'])) {
            $usuarioId = $_SESSION['usuario_id'];
            try {
                $controller->nova($usuarioId, $_POST['titulo'], $_POST['descricao'], $_POST['prioridade']);
                echo json_encode(["status" => "ok", "mensagem" => "Demanda cadastrada com sucesso!"]);
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    "status" => "erro",
                    "mensagem" => "Erro ao salvar demanda",
                    "detalhe" => $e->getMessage()
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "erro", "mensagem" => "Dados inválidos ou usuário não autenticado"]);
        }
        exit;

    case 'listar':
        if (!isset($_SESSION['usuario_id'])) {
            http_response_code(403);
            echo json_encode(["erro" => "Acesso negado"]);
            exit;
        }

        try {
            if ($_SESSION['perfil'] === 'sindico') {
                $demandas = $controller->listar();
            } else {
                $demandas = $controller->listarPorUsuario($_SESSION['usuario_id']);
            }
            echo json_encode($demandas);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                "erro" => "Erro ao listar demandas",
                "detalhe" => $e->getMessage()
            ]);
        }
        exit;

    case 'atualizarStatus':
        if ($_POST && isset($_POST['id'], $_POST['status'])) {
            try {
                $ok = $controller->atualizarStatus($_POST['id'], $_POST['status']);
                if ($ok) {
                    echo json_encode(["status" => "ok", "mensagem" => "Status atualizado com sucesso"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["status" => "erro", "mensagem" => "Não foi possível atualizar o status"]);
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    "status" => "erro",
                    "mensagem" => "Erro no banco ao atualizar status",
                    "detalhe" => $e->getMessage()
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "erro", "mensagem" => "Parâmetros inválidos"]);
        }
        exit;

    case 'atualizarRetorno':
        if ($_POST && isset($_POST['id'], $_POST['retorno'])) {
            $id = $_POST['id'];
            $retorno = $_POST['retorno'];

            try {
                $ok = $controller->atualizarRetorno($id, $retorno);
                if ($ok) {
                    echo json_encode(["status" => "ok", "mensagem" => "Retorno atualizado com sucesso!"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["status" => "erro", "mensagem" => "Falha ao atualizar o retorno"]);
                }
            } catch (Exception $e) {
                http_response_code(500);
                echo json_encode([
                    "status" => "erro",
                    "mensagem" => "Erro no banco ao atualizar retorno",
                    "detalhe" => $e->getMessage()
                ]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["status" => "erro", "mensagem" => "Parâmetros inválidos"]);
        }
        exit;

    default:
        http_response_code(400);
        echo json_encode(["status" => "erro", "mensagem" => "Ação inválida"]);
        exit;
}
