<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/config/conexao.php';

$jogador = jogadorAtual();
$jogos = ['cobrinha' => 'Cobrinha', 'nave' => 'Nave', 'tetris' => 'Tetris'];
$filtro = (string) ($_GET['jogo'] ?? 'cobrinha');
if (!array_key_exists($filtro, $jogos)) {
    $filtro = 'cobrinha';
}

$ranking = [];
$historico = [];
$erroBanco = false;
try {
    $pdo = conectarBanco();
    $consulta = $pdo->prepare(
        'SELECT p.pontuacao, p.data_hora, j.nome, j.id AS jogador_id
           FROM partidas p JOIN jogadores j ON j.id = p.jogador_id
          WHERE p.jogo = :jogo
          ORDER BY p.pontuacao DESC, p.data_hora ASC LIMIT 15'
    );
    $consulta->execute([':jogo' => $filtro]);
    $ranking = $consulta->fetchAll();

    if ($jogador) {
        $consulta = $pdo->prepare(
            'SELECT jogo, pontuacao, data_hora FROM partidas
              WHERE jogador_id = :id ORDER BY data_hora DESC, id DESC LIMIT 8'
        );
        $consulta->execute([':id' => $jogador->getId()]);
        $historico = $consulta->fetchAll();
    }
} catch (PDOException $erro) {
    error_log('[Arcade Mania] Falha ao carregar ranking: ' . $erro->getMessage());
    $erroBanco = true;
}
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#080b1a"><title>Ranking | Arcade Mania</title><link rel="stylesheet" href="css/estilo.css"></head>
<body><div class="page-glow" aria-hidden="true"></div>
<header class="site-header"><div class="container header-inner"><a href="index.php" class="brand"><span class="brand-mark">✳</span> ARCADE<span>MANIA</span></a><nav class="main-nav"><a href="index.php#jogos">JOGOS</a><a href="ranking.php" aria-current="page">🏆 RANKING</a></nav><a href="index.php" class="header-login">← VOLTAR</a></div></header>
<main class="container ranking-page"><div class="section-kicker">HALL DA FAMA</div><h1>OS MELHORES <em>JOGADORES.</em></h1><p>As maiores pontuações por partida de cada jogo. Seu recorde pode ser o próximo.</p>
<div class="ranking-tabs" aria-label="Escolha o jogo">
<?php foreach ($jogos as $slug => $nome): ?><a class="ranking-tab <?= $filtro === $slug ? 'is-active' : '' ?>" href="ranking.php?jogo=<?= escapar($slug) ?>"><?= escapar($nome) ?></a><?php endforeach; ?>
</div>
<div class="leaderboard-panel"><div class="leaderboard-title"><span>🏆 TOP 15 — <?= escapar(strtoupper($jogos[$filtro])) ?></span><span>PONTUAÇÃO</span></div>
<?php if ($erroBanco): ?><div class="empty-board">Não foi possível carregar as pontuações. Verifique se o MySQL está ativo e o banco foi importado.</div>
<?php elseif (!$ranking): ?><div class="empty-board">Ainda não há partidas registradas para <?= escapar($jogos[$filtro]) ?>. Seja o primeiro!</div>
<?php else: ?>
  <ol class="leaderboard-list">
  <?php foreach ($ranking as $posicao => $partida): ?>
    <li class="leaderboard-row <?= $jogador && (int)$partida['jogador_id'] === $jogador->getId() ? 'is-mine' : '' ?>">
      <span class="rank-place"><?= str_pad((string)($posicao + 1), 2, '0', STR_PAD_LEFT) ?></span>
      <span class="rank-medal"><?= ['🥇','🥈','🥉'][$posicao] ?? '🎮' ?></span>
      <span class="rank-name"><?= escapar((string)$partida['nome']) ?><?php if ($jogador && (int)$partida['jogador_id'] === $jogador->getId()): ?><small> VOCÊ</small><?php endif; ?></span>
      <strong class="rank-score"><?= number_format((int)$partida['pontuacao'], 0, ',', '.') ?> <small>PTS</small></strong>
    </li>
  <?php endforeach; ?>
  </ol>
<?php endif; ?>
</div>
<?php if ($jogador && !$erroBanco): ?><section class="history-panel"><div class="section-kicker">SUA TRAJETÓRIA</div><h2>ÚLTIMAS PARTIDAS</h2>
<?php if (!$historico): ?><p>Você ainda não concluiu nenhuma partida.</p>
<?php else: ?><div class="history-rows"><?php foreach ($historico as $partida): ?><div><span><?= escapar($jogos[$partida['jogo']] ?? $partida['jogo']) ?></span><span><?= escapar(date('d/m/Y H:i', strtotime((string)$partida['data_hora']))) ?></span><strong><?= number_format((int)$partida['pontuacao'], 0, ',', '.') ?> pts</strong></div><?php endforeach; ?></div><?php endif; ?></section><?php endif; ?>
<div class="back-center"><a href="index.php#jogos" class="button button-primary">← ESCOLHER UM JOGO</a></div>
</main><footer class="site-footer"><div class="container"><span>✳ ARCADE MANIA</span><span>Projeto acadêmico • PHP + POO + JavaScript</span><span>© <?= date('Y') ?></span></div></footer></body></html>
