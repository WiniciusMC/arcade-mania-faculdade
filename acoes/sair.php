<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf'] ?? ''))) {
    unset($_SESSION['jogador']);
}
header('Location: ../index.php');
exit;
