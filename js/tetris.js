/* Tetris — tabuleiro 10x20, sete peças, movimentos, rotação, queda e linhas completas. */
(() => {
  'use strict';
  const canvas = document.getElementById('game-canvas');
  if (!canvas || document.querySelector('.game-page')?.dataset.jogo !== 'tetris') return;
  const ctx = canvas.getContext('2d');
  const previa = document.getElementById('next-canvas');
  const ctxPrevia = previa.getContext('2d');
  const botao = document.getElementById('start-button');
  const colunas = 10, linhas = 20, tamanho = 30;
  const cores = { I: '#64d5ea', O: '#ffdb77', T: '#b68dfb', S: '#7dea9e', Z: '#f77c9f', J: '#77a8ff', L: '#ffac77' };
  const formas = {
    I: [[1, 1, 1, 1]], O: [[1, 1], [1, 1]], T: [[0, 1, 0], [1, 1, 1]],
    S: [[0, 1, 1], [1, 1, 0]], Z: [[1, 1, 0], [0, 1, 1]],
    J: [[1, 0, 0], [1, 1, 1]], L: [[0, 0, 1], [1, 1, 1]]
  };
  const valores = [0, 100, 300, 500, 800];

  let tabuleiro, atual, proxima, estatisticas, totalLinhas, pecas;
  let rodando = false, quadroId = 0, tempoAnterior = 0, tempoQueda = 0;

  function criarTabuleiro() {
    return Array.from({ length: linhas }, () => Array(colunas).fill(null));
  }

  function sortear() {
    const tipos = Object.keys(formas);
    return tipos[Math.floor(Math.random() * tipos.length)];
  }

  function criarPeca(tipo) {
    return { tipo, matriz: formas[tipo].map(linha => [...linha]), x: 0, y: 0 };
  }

  function colide(peca, deslocamentoX = 0, deslocamentoY = 0, matriz = peca.matriz) {
    for (let y = 0; y < matriz.length; y++) {
      for (let x = 0; x < matriz[y].length; x++) {
        if (!matriz[y][x]) continue;
        const novoX = peca.x + deslocamentoX + x;
        const novoY = peca.y + deslocamentoY + y;
        if (novoX < 0 || novoX >= colunas || novoY >= linhas) return true;
        if (novoY >= 0 && tabuleiro[novoY][novoX]) return true;
      }
    }
    return false;
  }

  function novaPeca() {
    atual = criarPeca(proxima);
    atual.x = Math.floor((colunas - atual.matriz[0].length) / 2);
    atual.y = 0;
    proxima = sortear();
    desenharPrevia();
    if (colide(atual)) terminar();
  }

  function totalPontos() {
    return estatisticas.simples * valores[1] + estatisticas.duplas * valores[2]
      + estatisticas.triplas * valores[3] + estatisticas.tetris * valores[4];
  }

  function atualizarPlacar() {
    ArcadeResultado.atualizar(totalPontos(), totalLinhas, totalPontos());
  }

  function iniciar() {
    cancelAnimationFrame(quadroId);
    tabuleiro = criarTabuleiro();
    estatisticas = { simples: 0, duplas: 0, triplas: 0, tetris: 0 };
    totalLinhas = 0; pecas = 0; tempoAnterior = 0; tempoQueda = 0;
    atual = null;
    proxima = sortear();
    rodando = true;
    novaPeca();
    atualizarPlacar();
    ArcadeResultado.iniciarVisual();
    desenhar();
    quadroId = requestAnimationFrame(quadro);
  }

  function terminar() {
    if (!rodando) return;
    rodando = false;
    cancelAnimationFrame(quadroId);
    desenhar();
    ArcadeResultado.finalizar({ ...estatisticas }, totalPontos());
  }

  function mover(dx, dy) {
    if (!rodando || !atual) return false;
    if (colide(atual, dx, dy)) return false;
    atual.x += dx; atual.y += dy;
    return true;
  }

  function girar() {
    if (!rodando || !atual) return;
    const original = atual.matriz;
    const rotacionada = original[0].map((_, indice) => original.map(linha => linha[indice]).reverse());
    // Pequeno ajuste lateral para que a rotação funcione perto das bordas.
    for (const ajuste of [0, -1, 1, -2, 2]) {
      if (!colide(atual, ajuste, 0, rotacionada)) {
        atual.x += ajuste;
        atual.matriz = rotacionada;
        return;
      }
    }
  }

  function travarPeca() {
    atual.matriz.forEach((linha, y) => linha.forEach((valor, x) => {
      if (valor && atual.y + y >= 0) tabuleiro[atual.y + y][atual.x + x] = atual.tipo;
    }));
    pecas++;
    let eliminadas = 0;
    for (let y = linhas - 1; y >= 0; y--) {
      if (tabuleiro[y].every(Boolean)) {
        tabuleiro.splice(y, 1);
        tabuleiro.unshift(Array(colunas).fill(null));
        eliminadas++;
        y++; // Reavaliar a linha deslocada para esta posição.
      }
    }
    if (eliminadas) {
      totalLinhas += eliminadas;
      const chaves = [null, 'simples', 'duplas', 'triplas', 'tetris'];
      estatisticas[chaves[eliminadas]]++;
      atualizarPlacar();
    }
    novaPeca();
  }

  function descer() {
    if (!rodando || !atual) return;
    if (!mover(0, 1)) travarPeca();
    tempoQueda = 0;
  }

  function quedaInstantanea() {
    if (!rodando) return;
    while (mover(0, 1)) { /* percorre até a base */ }
    travarPeca();
    tempoQueda = 0;
  }

  function desenharCelula(contexto, x, y, tipo, escala) {
    contexto.fillStyle = cores[tipo];
    contexto.fillRect(x * escala + 1, y * escala + 1, escala - 2, escala - 2);
    contexto.fillStyle = '#ffffff4b';
    contexto.fillRect(x * escala + 3, y * escala + 3, escala - 6, 4);
    contexto.fillStyle = '#00000036';
    contexto.fillRect(x * escala + escala - 5, y * escala + 3, 3, escala - 6);
  }

  function desenhar() {
    ctx.fillStyle = '#0c1226';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.strokeStyle = '#202b44';
    ctx.lineWidth = .8;
    for (let x = 0; x <= colunas; x++) {
      ctx.beginPath(); ctx.moveTo(x * tamanho, 0); ctx.lineTo(x * tamanho, canvas.height); ctx.stroke();
    }
    for (let y = 0; y <= linhas; y++) {
      ctx.beginPath(); ctx.moveTo(0, y * tamanho); ctx.lineTo(canvas.width, y * tamanho); ctx.stroke();
    }
    tabuleiro.forEach((linha, y) => linha.forEach((tipo, x) => {
      if (tipo) desenharCelula(ctx, x, y, tipo, tamanho);
    }));
    if (atual) {
      atual.matriz.forEach((linha, y) => linha.forEach((valor, x) => {
        if (valor && atual.y + y >= 0) desenharCelula(ctx, atual.x + x, atual.y + y, atual.tipo, tamanho);
      }));
    }
  }

  function desenharPrevia() {
    ctxPrevia.fillStyle = '#0b1224';
    ctxPrevia.fillRect(0, 0, previa.width, previa.height);
    if (!proxima) return;
    const matriz = formas[proxima];
    const escala = 23;
    const deslocamentoX = (previa.width - matriz[0].length * escala) / 2;
    const deslocamentoY = (previa.height - matriz.length * escala) / 2;
    ctxPrevia.save();
    ctxPrevia.translate(deslocamentoX, deslocamentoY);
    matriz.forEach((linha, y) => linha.forEach((valor, x) => {
      if (valor) desenharCelula(ctxPrevia, x, y, proxima, escala);
    }));
    ctxPrevia.restore();
  }

  function quadro(agora) {
    if (!rodando) return;
    const delta = tempoAnterior === 0 ? 0 : Math.min(agora - tempoAnterior, 100);
    tempoAnterior = agora;
    tempoQueda += delta;
    const intervalo = Math.max(135, 680 - Math.floor(totalLinhas / 10) * 55);
    if (tempoQueda >= intervalo) descer();
    if (rodando) {
      desenhar();
      quadroId = requestAnimationFrame(quadro);
    }
  }

  function executar(acao) {
    if (!rodando) return;
    if (acao === 'left') mover(-1, 0);
    if (acao === 'right') mover(1, 0);
    if (acao === 'down') descer();
    if (acao === 'rotate') girar();
    if (acao === 'drop') quedaInstantanea();
    desenhar();
  }

  document.addEventListener('keydown', evento => {
    const mapa = { ArrowLeft: 'left', ArrowRight: 'right', ArrowDown: 'down', ArrowUp: 'rotate', ' ': 'drop', x: 'rotate', X: 'rotate' };
    const acao = mapa[evento.key];
    if (!acao || !rodando) return;
    evento.preventDefault();
    executar(acao);
  });
  document.querySelectorAll('.touch-button').forEach(toque => {
    toque.addEventListener('pointerdown', evento => {
      evento.preventDefault();
      executar(toque.dataset.action);
    });
  });
  botao.addEventListener('click', iniciar);
  tabuleiro = criarTabuleiro();
  atual = null; proxima = sortear();
  desenhar(); desenharPrevia();
})();
