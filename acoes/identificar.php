<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf'] ?? ''))) {
    header('Location: ../index.php?erro=seguranca');
    exit;
}

try {
    $jogador = new Jogador((string) ($_POST['nome'] ?? ''));
    $conexao = conectarBanco();

    $consulta = $conexao->prepare('SELECT id FROM jogadores WHERE nome = :nome LIMIT 1');
    $consulta->execute([':nome' => $jogador->getNome()]);
    $id = $consulta->fetchColumn();

    if ($id === false) {
        $consulta = $conexao->prepare('INSERT INTO jogadores (nome) VALUES (:nome)');
        $consulta->execute([':nome' => $jogador->getNome()]);
        $id = $conexao->lastInsertId();
    }

    $jogador->setId((int) $id);
    session_regenerate_id(true);
    $_SESSION['jogador'] = [
        'id' => $jogador->getId(),
        'nome' => $jogador->getNome(),
    ];
    header('Location: ../index.php?bemvindo=1');
} catch (InvalidArgumentException $erro) {
    header('Location: ../index.php?erro=nome');
} catch (PDOException $erro) {
    error_log('[Arcade Mania] Falha ao identificar jogador: ' . $erro->getMessage());
    header('Location: ../index.php?erro=banco');
}
exit;
