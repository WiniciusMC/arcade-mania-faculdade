<?php
declare(strict_types=1);

// Preparação comum: sessão, token do formulário e carregamento das classes.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

spl_autoload_register(function (string $nomeClasse): void {
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/D', $nomeClasse)) {
        return;
    }

    $arquivo = __DIR__ . '/../classes/' . $nomeClasse . '.php';
    if (is_file($arquivo)) {
        require_once $arquivo;
    }
});

if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function jogadorAtual(): ?Jogador
{
    if (!isset($_SESSION['jogador']['id'], $_SESSION['jogador']['nome'])) {
        return null;
    }

    return new Jogador((string) $_SESSION['jogador']['nome'], (int) $_SESSION['jogador']['id']);
}

function exigirJogador(): Jogador
{
    $jogador = jogadorAtual();
    if ($jogador === null) {
        header('Location: ../index.php?erro=identifique');
        exit;
    }

    return $jogador;
}
