<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/bootstrap.php';
$jogador = exigirJogador();
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="theme-color" content="#080b1a"><title><?= escapar($titulo) ?> | Arcade Mania</title><link rel="stylesheet" href="../css/estilo.css"><script src="../js/jogo-comum.js" defer></script><script src="../js/<?= escapar($slug) ?>.js" defer></script></head>
<body><div class="page-glow" aria-hidden="true"></div>
<header class="site-header"><div class="container header-inner"><a href="../index.php" class="brand"><span class="brand-mark">✳</span> ARCADE<span>MANIA</span></a><nav class="main-nav"><a href="../index.php#jogos">← JOGOS</a><a href="../ranking.php?jogo=<?= escapar($slug) ?>">🏆 RANKING</a></nav><span class="player-chip">👾 <?= escapar($jogador->getNome()) ?></span></div></header>
<main class="container game-page theme-<?= escapar($tema) ?>" data-jogo="<?= escapar($slug) ?>" data-csrf="<?= escapar($_SESSION['csrf_token']) ?>">
  <div class="game-heading"><div><div class="section-kicker">VOCÊ ESTÁ JOGANDO / <?= escapar($subtitulo) ?></div><h1><?= escapar($titulo) ?><span class="heading-dot">.</span></h1><p><?= escapar($descricao) ?></p></div><a class="button button-ghost" href="../index.php#jogos">← VOLTAR AOS JOGOS</a></div>
  <div class="game-layout <?= $slug === 'tetris' ? 'layout-tetris' : '' ?>">
    <section class="game-board-panel" aria-label="Área do jogo">
      <div class="board-top"><span><span class="pulse-dot"></span> <?= escapar($subtitulo) ?></span><span>● REC</span></div>
      <div class="canvas-frame <?= $slug === 'tetris' ? 'tall-frame' : '' ?>">
        <canvas id="game-canvas" width="<?= $largura ?>" height="<?= $altura ?>" aria-label="Tela do jogo <?= escapar($titulo) ?>"></canvas>
        <div id="game-overlay" class="game-overlay"><div><span class="overlay-icon">▶</span><strong>PRONTO PARA JOGAR?</strong><small>Clique em INICIAR PARTIDA</small></div></div>
      </div>
      <div class="mobile-controls" aria-label="Controles de toque">
        <?php foreach ($controles as [$acao, $simbolo]): ?><button type="button" class="touch-button" data-action="<?= escapar($acao) ?>" aria-label="Controle <?= escapar($acao) ?>"><?= escapar($simbolo) ?></button><?php endforeach; ?>
      </div>
      <p class="board-caption">PARTIDA ONLINE • ARCADE MANIA</p>
    </section>
    <aside class="game-sidebar">
      <div class="sidebar-card scoreboard"><div class="sidebar-label">SEU DESEMPENHO</div><div class="score-number" id="score-value">0</div><span class="score-unit">PONTOS</span><div class="stat-grid"><div><small><?= escapar($primeiroRotulo) ?></small><strong id="stat-primary">0</strong></div><div><small><?= escapar($segundoRotulo) ?></small><strong id="stat-secondary"><?= $slug === 'nave' ? '3' : '0' ?></strong></div></div></div>
      <?php if ($slug === 'tetris'): ?><div class="sidebar-card next-piece"><div class="sidebar-label">PRÓXIMA PEÇA</div><canvas id="next-canvas" width="120" height="120" aria-label="Prévia da próxima peça"></canvas></div><?php endif; ?>
      <div class="sidebar-card"><div class="sidebar-label">COMO JOGAR</div><ul class="how-to-list"><?php foreach ($instrucoes as $instrucao): ?><li><?= escapar($instrucao) ?></li><?php endforeach; ?></ul></div>
      <button type="button" class="button button-primary button-start" id="start-button">▶ INICIAR PARTIDA</button>
      <a href="../ranking.php?jogo=<?= escapar($slug) ?>" class="button button-ghost button-ranking">🏆 VER RANKING</a>
      <section id="result-panel" class="result-panel" aria-live="polite" hidden><div class="sidebar-label">FIM DE JOGO</div><strong id="result-value">0 PONTOS</strong><p id="result-status">Registrando sua pontuação...</p><a class="result-link" href="../ranking.php?jogo=<?= escapar($slug) ?>">VER CLASSIFICAÇÃO →</a></section>
    </aside>
  </div>
</main><footer class="site-footer"><div class="container"><span>✳ ARCADE MANIA</span><span>Desenvolvido com PHP orientado a objetos</span><span>© <?= date('Y') ?></span></div></footer>
</body></html>
