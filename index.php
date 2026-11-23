<?php
declare(strict_types=1);
require_once __DIR__ . '/config/bootstrap.php';
$jogador = jogadorAtual();
$erro = (string) ($_GET['erro'] ?? '');
$mensagens = [
    'identifique' => 'Informe seu nome antes de iniciar uma partida.',
    'seguranca' => 'A sessão expirou. Atualize a página e tente novamente.',
    'nome' => 'Digite um nome válido, de 2 a 50 caracteres.',
    'banco' => 'Não foi possível conectar ao banco. Inicie o MySQL e importe database/arcade_mania.sql.',
];
$catalogo = [
    ['slug' => 'cobrinha', 'numero' => '01', 'nome' => 'Cobrinha', 'subtitulo' => 'SNAKE CLASSIC', 'descricao' => 'Colete os alimentos e aumente sua pontuação sem esbarrar!', 'dificuldade' => 'FÁCIL', 'cor' => 'verde'],
    ['slug' => 'nave', 'numero' => '02', 'nome' => 'Nave Espacial', 'subtitulo' => 'SPACE DEFENDER', 'descricao' => 'Enfrente ondas de inimigos e defenda sua nave espacial.', 'dificuldade' => 'MÉDIO', 'cor' => 'rosa'],
    ['slug' => 'tetris', 'numero' => '03', 'nome' => 'Tetris', 'subtitulo' => 'BLOCK PUZZLE', 'descricao' => 'Encaixe as peças, complete linhas e marque o máximo de pontos.', 'dificuldade' => 'MÉDIO', 'cor' => 'azul'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#080b1a">
  <title>Arcade Mania — Seu fliperama virtual</title>
  <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<div class="page-glow" aria-hidden="true"></div>
<header class="site-header">
  <div class="container header-inner">
    <a href="index.php" class="brand" aria-label="Arcade Mania, página inicial"><span class="brand-mark">✳</span> ARCADE<span>MANIA</span></a>
    <nav class="main-nav" aria-label="Menu principal">
      <a href="#jogos">JOGOS</a>
      <a href="ranking.php">🏆 RANKING</a>
    </nav>
    <?php if ($jogador): ?>
      <form action="acoes/sair.php" method="post" class="header-player">
        <input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf_token']) ?>">
        <span>👾 <?= escapar($jogador->getNome()) ?></span>
        <button type="submit" class="logout-button">Sair</button>
      </form>
    <?php else: ?>
      <a class="header-login" href="#entrar">ENTRAR ↗</a>
    <?php endif; ?>
  </div>
</header>
<main>
  <section class="hero container">
    <div class="hero-copy">
      <div class="eyebrow"><span class="pulse-dot"></span> FLIPERAMA ONLINE • 3 JOGOS DISPONÍVEIS</div>
      <h1>A DIVERSÃO<br>COMEÇA <em>AQUI.</em></h1>
      <p>Três clássicos de arcade em um só lugar. Entre na partida, supere seu recorde e conquiste o topo do ranking!</p>
      <div class="hero-actions"><a class="button button-primary" href="<?= $jogador ? '#jogos' : '#entrar' ?>">▶ <?= $jogador ? 'ESCOLHER JOGO' : 'COMEÇAR A JOGAR' ?></a><a class="button button-ghost" href="ranking.php">VER RANKING →</a></div>
      <div class="hero-meta"><span><strong>03</strong> JOGOS</span><span class="meta-separator"></span><span><strong>100%</strong> NO NAVEGADOR</span><span class="meta-separator"></span><span><strong>∞</strong> TENTATIVAS</span></div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <div class="art-spark spark-a">✦</div><div class="art-spark spark-b">✳</div>
      <div class="hero-arcade"><div class="arcade-top">★ ARCADE MANIA ★</div><div class="arcade-screen"><div class="scanlines"></div><div class="arcade-pixels"><b>▟</b><b>▞</b><b>▚</b></div><div class="pixel-message">READY<br><span>PLAYER 1?</span></div></div><div class="arcade-controls"><span class="arcade-stick"></span><span class="arcade-btn arcade-btn-a"></span><span class="arcade-btn arcade-btn-b"></span></div><div class="arcade-base"></div></div>
      <span class="hero-float float-left">+100</span><span class="hero-float float-right">HIGH SCORE!</span>
    </div>
  </section>
  <section class="section container" id="entrar">
    <div class="join-panel">
      <div><div class="section-kicker">01 / IDENTIFICAÇÃO</div><h2><?= $jogador ? 'JOGADOR CONECTADO' : 'QUAL É O SEU NOME?' ?></h2><p><?= $jogador ? 'Seu progresso será registrado com esse nome. Escolha um jogo logo abaixo.' : 'Você só precisa de um nome para começar a jogar e entrar no ranking.' ?></p></div>
      <?php if ($jogador): ?>
        <div class="joined-user"><span>● ONLINE</span><strong><?= escapar($jogador->getNome()) ?></strong><a href="#jogos" class="button button-primary">ESCOLHER JOGO →</a></div>
      <?php else: ?>
        <form action="acoes/identificar.php" method="post" class="join-form">
          <input type="hidden" name="csrf" value="<?= escapar($_SESSION['csrf_token']) ?>">
          <label for="player-name">NOME DO JOGADOR</label>
          <div class="join-input-row"><input id="player-name" type="text" name="nome" minlength="2" maxlength="50" autocomplete="nickname" placeholder="Digite seu nome..." required><button class="button button-primary" type="submit">ENTRAR →</button></div>
          <small>Sem cadastro, sem senha. Apenas diversão.</small>
        </form>
      <?php endif; ?>
      <?php if (isset($mensagens[$erro])): ?><p class="notice notice-error" role="alert"><?= escapar($mensagens[$erro]) ?></p><?php endif; ?>
      <?php if ($jogador && isset($_GET['bemvindo'])): ?><p class="notice notice-success" role="status">Tudo pronto. Escolha seu jogo!</p><?php endif; ?>
    </div>
  </section>
  <section class="section container" id="jogos">
    <div class="section-header"><div><div class="section-kicker">02 / ESCOLHA SUA AVENTURA</div><h2>SELECIONE UM JOGO<span class="heading-dot">.</span></h2></div><p>Três desafios. Um objetivo: bater seu recorde.</p></div>
    <div class="game-catalog">
      <?php foreach ($catalogo as $item): ?>
      <article class="catalog-card card-<?= escapar($item['cor']) ?>">
        <div class="catalog-art art-<?= escapar($item['slug']) ?>" aria-hidden="true">
          <span class="catalog-index"><?= escapar($item['numero']) ?> / 03</span>
          <?php if ($item['slug'] === 'cobrinha'): ?>
            <div class="snake-illustration"><span class="snake-square snake-head"></span><span class="snake-square"></span><span class="snake-square"></span><span class="snake-square"></span><span class="snake-square"></span></div><span class="snake-fruit">●</span>
          <?php elseif ($item['slug'] === 'nave'): ?>
            <div class="space-illustration"><span class="space-alien">▟▙</span><span class="space-laser">│</span><span class="space-ship">▲</span></div>
          <?php else: ?>
            <div class="tetris-illustration"><span class="block-piece c-cyan"></span><span class="block-piece c-cyan"></span><span class="block-piece c-cyan"></span><span class="block-piece c-cyan"></span><span class="block-piece c-purple"></span><span class="block-piece c-purple"></span><span class="block-piece c-purple"></span><span class="block-piece c-purple"></span></div>
          <?php endif; ?>
        </div>
        <div class="catalog-body"><div class="card-eyebrow"><?= escapar($item['subtitulo']) ?> <span><?= escapar($item['dificuldade']) ?></span></div><h3><?= escapar($item['nome']) ?></h3><p><?= escapar($item['descricao']) ?></p><a class="card-play" href="<?= $jogador ? 'jogos/' . escapar($item['slug']) . '.php' : '#entrar' ?>"><?= $jogador ? 'JOGAR AGORA' : 'IDENTIFIQUE-SE' ?> <span>↗</span></a></div>
      </article>
      <?php endforeach; ?>
    </div>
  </section>
  <section class="container footer-cta"><div><span>🏆 DESAFIE A SI MESMO</span><h2>SEU NOME NO TOPO<br>DO RANKING?</h2></div><a class="button button-ghost" href="ranking.php">CONFERIR PONTUAÇÕES ↗</a></section>
</main>
<footer class="site-footer"><div class="container"><span>✳ ARCADE MANIA</span><span>Projeto acadêmico • PHP + POO + JavaScript</span><span>© <?= date('Y') ?></span></div></footer>
</body></html>
