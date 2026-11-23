/* Jogo de nave — controles, tiros, inimigos, ondas e colisões via canvas. */
(() => {
  'use strict';
  const canvas = document.getElementById('game-canvas');
  if (!canvas || document.querySelector('.game-page')?.dataset.jogo !== 'nave') return;
  const ctx = canvas.getContext('2d');
  const botao = document.getElementById('start-button');
  const teclas = new Set();
  const estrelas = Array.from({ length: 65 }, () => ({
    x: Math.random() * canvas.width, y: Math.random() * canvas.height, r: Math.random() * 1.5 + .5
  }));
  let jogador, inimigos, tiros, tirosInimigos, abatidos, vidas, onda;
  let direcaoInimigos, disparoPendente, tempoTiro, tempoInimigo, invulneravel;
  let rodando = false, quadroId = 0, tempoAnterior = 0;

  function novaOnda() {
    inimigos = [];
    for (let linha = 0; linha < 4; linha++) {
      for (let coluna = 0; coluna < 8; coluna++) {
        inimigos.push({ x: 78 + coluna * 60, y: 51 + linha * 38, w: 33, h: 22, linha });
      }
    }
    direcaoInimigos = 1;
    tempoInimigo = 1;
    onda++;
  }

  function atualizarPlacar() {
    ArcadeResultado.atualizar(abatidos * 20, abatidos, vidas);
  }

  function iniciar() {
    cancelAnimationFrame(quadroId);
    jogador = { x: canvas.width / 2 - 22, y: canvas.height - 53, w: 44, h: 27 };
    tiros = [];
    tirosInimigos = [];
    abatidos = 0;
    vidas = 3;
    onda = 0;
    disparoPendente = false;
    tempoTiro = 0;
    invulneravel = 0;
    tempoAnterior = 0;
    teclas.clear();
    novaOnda();
    rodando = true;
    atualizarPlacar();
    ArcadeResultado.iniciarVisual();
    quadroId = requestAnimationFrame(quadro);
  }

  function terminar() {
    if (!rodando) return;
    rodando = false;
    teclas.clear();
    cancelAnimationFrame(quadroId);
    desenhar();
    ArcadeResultado.finalizar({ inimigos: abatidos }, abatidos * 20);
  }

  function acertou(a, b) {
    return a.x < b.x + b.w && a.x + a.w > b.x && a.y < b.y + b.h && a.y + a.h > b.y;
  }

  function avancar(delta) {
    if (teclas.has('left')) jogador.x -= 310 * delta;
    if (teclas.has('right')) jogador.x += 310 * delta;
    jogador.x = Math.max(10, Math.min(canvas.width - jogador.w - 10, jogador.x));

    tempoTiro = Math.max(0, tempoTiro - delta);
    if ((teclas.has('shoot') || disparoPendente) && tempoTiro === 0) {
      tiros.push({ x: jogador.x + jogador.w / 2 - 2, y: jogador.y - 12, w: 4, h: 14 });
      tempoTiro = .2;
      disparoPendente = false;
    }

    tiros.forEach(t => { t.y -= 425 * delta; });
    tirosInimigos.forEach(t => { t.y += (210 + onda * 13) * delta; });
    tiros = tiros.filter(t => t.y + t.h >= 0);
    tirosInimigos = tirosInimigos.filter(t => t.y < canvas.height + t.h);

    const velocidade = 29 + onda * 8;
    inimigos.forEach(i => { i.x += direcaoInimigos * velocidade * delta; });
    if (inimigos.some(i => i.x < 12 || i.x + i.w > canvas.width - 12)) {
      direcaoInimigos *= -1;
      inimigos.forEach(i => {
        i.x = Math.max(12, Math.min(canvas.width - 12 - i.w, i.x));
        i.y += 15;
      });
    }

    for (let t = tiros.length - 1; t >= 0; t--) {
      const alvo = inimigos.findIndex(i => acertou(tiros[t], i));
      if (alvo !== -1) {
        tiros.splice(t, 1);
        inimigos.splice(alvo, 1);
        abatidos++;
        atualizarPlacar();
      }
    }

    tempoInimigo -= delta;
    if (tempoInimigo <= 0 && inimigos.length) {
      const atirador = inimigos[Math.floor(Math.random() * inimigos.length)];
      tirosInimigos.push({ x: atirador.x + atirador.w / 2 - 3, y: atirador.y + atirador.h, w: 6, h: 14 });
      tempoInimigo = Math.max(.43, 1.12 - onda * .04);
    }

    invulneravel = Math.max(0, invulneravel - delta);
    if (invulneravel === 0) {
      const indice = tirosInimigos.findIndex(t => acertou(t, jogador));
      if (indice !== -1) {
        tirosInimigos.splice(indice, 1);
        vidas--;
        invulneravel = 1.2;
        atualizarPlacar();
        if (vidas <= 0) { terminar(); return; }
      }
    }

    if (inimigos.some(i => i.y + i.h >= jogador.y)) { terminar(); return; }
    if (inimigos.length === 0) {
      novaOnda();
      tirosInimigos = [];
    }
  }

  function desenhar() {
    ctx.fillStyle = '#090d20';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    for (const estrela of estrelas) {
      ctx.fillStyle = '#7a91b9';
      ctx.fillRect(estrela.x, estrela.y, estrela.r, estrela.r);
    }
    ctx.fillStyle = '#283a63';
    ctx.fillRect(0, canvas.height - 15, canvas.width, 2);
    inimigos.forEach(i => {
      ctx.fillStyle = ['#f984cc', '#d993ff', '#b98dff', '#8ec8fc'][i.linha];
      ctx.fillRect(i.x + 5, i.y, i.w - 10, 7);
      ctx.fillRect(i.x, i.y + 7, i.w, 10);
      ctx.fillRect(i.x + 4, i.y + 17, 7, 5);
      ctx.fillRect(i.x + i.w - 11, i.y + 17, 7, 5);
      ctx.fillStyle = '#15152c';
      ctx.fillRect(i.x + 9, i.y + 10, 4, 4);
      ctx.fillRect(i.x + i.w - 13, i.y + 10, 4, 4);
    });
    ctx.fillStyle = '#faff86';
    tiros.forEach(t => ctx.fillRect(t.x, t.y, t.w, t.h));
    ctx.fillStyle = '#ff689c';
    tirosInimigos.forEach(t => ctx.fillRect(t.x, t.y, t.w, t.h));
    if (jogador && (invulneravel <= 0 || Math.floor(invulneravel * 10) % 2 === 0)) {
      ctx.fillStyle = '#7ae6ff';
      ctx.beginPath();
      ctx.moveTo(jogador.x + 22, jogador.y);
      ctx.lineTo(jogador.x + 44, jogador.y + 26);
      ctx.lineTo(jogador.x, jogador.y + 26);
      ctx.closePath(); ctx.fill();
      ctx.fillStyle = '#d8fbff'; ctx.fillRect(jogador.x + 19, jogador.y + 11, 6, 8);
      ctx.fillStyle = '#ffcc5b'; ctx.fillRect(jogador.x + 9, jogador.y + 27, 7, 5);
      ctx.fillRect(jogador.x + 28, jogador.y + 27, 7, 5);
    }
    ctx.fillStyle = '#b9c5e5';
    ctx.font = 'bold 13px monospace';
    ctx.fillText('ONDA ' + String(onda).padStart(2, '0'), 15, 23);
    ctx.fillText('VIDAS ' + '♥'.repeat(Math.max(0, vidas)), canvas.width - 110, 23);
  }

  function quadro(agora) {
    if (!rodando) return;
    const delta = tempoAnterior === 0 ? 0 : Math.min((agora - tempoAnterior) / 1000, .04);
    tempoAnterior = agora;
    avancar(delta);
    if (rodando) {
      desenhar();
      quadroId = requestAnimationFrame(quadro);
    }
  }

  function codigoParaAcao(chave) {
    if (chave === 'ArrowLeft' || chave.toLowerCase() === 'a') return 'left';
    if (chave === 'ArrowRight' || chave.toLowerCase() === 'd') return 'right';
    if (chave === ' ') return 'shoot';
    return null;
  }
  document.addEventListener('keydown', evento => {
    if (!rodando) return;
    const acao = codigoParaAcao(evento.key);
    if (!acao) return;
    evento.preventDefault(); teclas.add(acao);
  });
  document.addEventListener('keyup', evento => {
    const acao = codigoParaAcao(evento.key);
    if (acao) teclas.delete(acao);
  });
  window.addEventListener('blur', () => teclas.clear());
  document.querySelectorAll('.touch-button').forEach(toque => {
    const acao = toque.dataset.action;
    toque.addEventListener('pointerdown', evento => {
      evento.preventDefault();
      if (!rodando) return;
      teclas.add(acao);
      toque.classList.add('is-pressed');
      toque.setPointerCapture(evento.pointerId);
    });
    const soltar = () => { teclas.delete(acao); toque.classList.remove('is-pressed'); };
    toque.addEventListener('pointerup', soltar);
    toque.addEventListener('pointercancel', soltar);
    toque.addEventListener('lostpointercapture', soltar);
  });
  botao.addEventListener('click', iniciar);
  jogador = { x: canvas.width / 2 - 22, y: canvas.height - 53, w: 44, h: 27 };
  vidas = 3; abatidos = 0; onda = 0; tiros = []; tirosInimigos = []; invulneravel = 0;
  novaOnda(); desenhar();
})();
