<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

// Este teste não precisa do MySQL. Demonstra os conceitos exigidos.
$jogos = [new JogoCobrinha(), new JogoNave(), new JogoTetris()];
$estatisticas = [
    'cobrinha' => ['alimentos' => 5],
    'nave' => ['inimigos' => 5],
    'tetris' => ['simples' => 1, 'duplas' => 1, 'triplas' => 0, 'tetris' => 1],
];
$esperado = ['cobrinha' => 50, 'nave' => 100, 'tetris' => 1200];

$falhas = 0;
echo "TESTE DE POO — ARCADE MANIA\n";
echo "==========================\n";

// Polimorfismo: percorremos o array como objetos do tipo abstrato Jogo.
foreach ($jogos as $jogo) {
    $tipo = $jogo->getIdentificador();
    $resultado = $jogo->calcularPontuacao($estatisticas[$tipo]);
    $ok = $resultado === $esperado[$tipo];
    echo ($ok ? '[OK] ' : '[ERRO] ') . $jogo->getNome() . ': ' . $resultado . " pontos\n";
    if (!$ok) $falhas++;
}

try {
    (new JogoCobrinha())->calcularPontuacao(['alimentos' => -1]);
    echo "[ERRO] A exceção não foi lançada\n";
    $falhas++;
} catch (PontuacaoInvalidaException $erro) {
    echo "[OK] Exceção personalizada tratada por try/catch\n";
}

echo "\nRESULTADO: " . ($falhas === 0 ? 'TODOS OS TESTES PASSARAM' : "$falhas FALHA(S)") . "\n";
