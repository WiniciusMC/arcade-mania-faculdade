<?php
declare(strict_types=1);

/**
 * Conexão MySQL via PDO. No XAMPP padrão, o usuário costuma ser root sem senha.
 * Se seu MySQL tiver senha, ajuste ARCADE_DB_PASSWORD no ambiente local.
 * Nunca publique senhas no GitHub.
 */
function conectarBanco(): PDO
{
    $host = getenv('ARCADE_DB_HOST') ?: '127.0.0.1';
    $porta = getenv('ARCADE_DB_PORT') ?: '3306';
    $banco = getenv('ARCADE_DB_NAME') ?: 'arcade_mania';
    $usuario = getenv('ARCADE_DB_USER') ?: 'root';
    $senha = getenv('ARCADE_DB_PASSWORD');
    $senha = ($senha === false) ? '' : $senha;

    $dsn = "mysql:host={$host};port={$porta};dbname={$banco};charset=utf8mb4";

    return new PDO($dsn, $usuario, $senha, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
