<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/conexao.php';

header('Content-Type: application/json; charset=utf-8');

function responder(int $codigo, array $dados): void
{
    http_response_code($codigo);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(405, ['sucesso' => false, 'mensagem' => 'Use POST para finalizar a partida.']);
}

$jogador = jogadorAtual();
if ($jogador === null) {
    responder(401, ['sucesso' => false, 'mensagem' => 'Identifique-se na página inicial.']);
}

$corpo = file_get_contents('php://input');
if ($corpo === false || strlen($corpo) > 8192) {
    responder(400, ['sucesso' => false, 'mensagem' => 'Dados da partida inválidos.']);
}

$dados = json_decode($corpo, true);
if (!is_array($dados)) {
    responder(400, ['sucesso' => false, 'mensagem' => 'JSON inválido.']);
}

if (!hash_equals($_SESSION['csrf_token'], (string) ($dados['csrf'] ?? ''))) {
    responder(403, ['sucesso' => false, 'mensagem' => 'Falha na validação de segurança.']);
}

if (!is_string($dados['jogo'] ?? null) || !is_array($dados['estatisticas'] ?? null)) {
    responder(400, ['sucesso' => false, 'mensagem' => 'Jogo ou estatísticas ausentes.']);
}

try {
    $fliperama = new Fliperama(conectarBanco());
    $jogo = $fliperama->obterJogo($dados['jogo']);
    $pontos = $fliperama->finalizarPartida($jogador, $jogo, $dados['estatisticas']);
    responder(200, ['sucesso' => true, 'pontos' => $pontos, 'jogo' => $jogo->getNome()]);
} catch (PontuacaoInvalidaException $erro) {
    responder(422, ['sucesso' => false, 'mensagem' => $erro->getMessage()]);
} catch (InvalidArgumentException $erro) {
    responder(400, ['sucesso' => false, 'mensagem' => $erro->getMessage()]);
} catch (PDOException $erro) {
    error_log('[Arcade Mania] Falha ao registrar partida: ' . $erro->getMessage());
    responder(500, ['sucesso' => false, 'mensagem' => 'Não foi possível salvar a partida. Verifique o MySQL.']);
}
