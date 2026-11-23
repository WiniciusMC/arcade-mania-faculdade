/* Jogo da Cobrinha — movimento, colisão e coleta de alimentos no navegador. */
(() => {
  'use strict';
  const canvas = document.getElementById('game-canvas');
  if (!canvas || document.querySelector('.game-page')?.dataset.jogo !== 'cobrinha') return;
  const ctx = canvas.getContext('2d');
  const tamanho = 24;
  const colunas = canvas.width / tamanho;
  const linhas = canvas.height / tamanho;
  const botao = document.getElementById('start-button');

  let cobra, direcao, proximaDirecao, alimento, quantidade, rodando = false, intervalo;

  function comidaAleatoria() {
    const vazios = [];
    for (let y = 0; y < linhas; y++) {
      for (let x = 0; x < colunas; x++) {
        if (!cobra.some(parte => parte.x === x && parte.y === y)) vazios.push({ x, y });
      }
    }
    return vazios.length ? vazios[Math.floor(Math.random() * vazios.length)] : null;
  }

  function reiniciar() {
    clearInterval(intervalo);
    cobra = [{ x: 8, y: 10 }, { x: 7, y: 10 }, { x: 6, y: 10 }];
    direcao = { x: 1, y: 0 };
    proximaDirecao = { x: 1, y: 0 };
    quantidade = 0;
    alimento = comidaAleatoria();
    rodando = true;
    ArcadeResultado.atualizar(0, 0, 0);
    ArcadeResultado.iniciarVisual();
    desenhar();
    intervalo = setInterval(avancar, 130);
  }

  function encerrar() {
    if (!rodando) return;
    rodando = false;
    clearInterval(intervalo);
    ArcadeResultado.finalizar({ alimentos: quantidade }, quantidade * 10);
  }

  function mudarDirecao(x, y) {
    if (!rodando) return;
    if (x === -direcao.x && y === -direcao.y) return;
    proximaDirecao = { x, y };
  }

  function avancar() {
    direcao = proximaDirecao;
    const cabeca = { x: cobra[0].x + direcao.x, y: cobra[0].y + direcao.y };
    const comeu = alimento && cabeca.x === alimento.x && cabeca.y === alimento.y;
    const corpoQueBloqueia = comeu ? cobra : cobra.slice(0, -1);
    if (cabeca.x < 0 || cabeca.x >= colunas || cabeca.y < 0 || cabeca.y >= linhas ||
        corpoQueBloqueia.some(parte => parte.x === cabeca.x && parte.y === cabeca.y)) {
      encerrar();
      return;
    }

    cobra.unshift(cabeca);
    if (comeu) {
      quantidade++;
      ArcadeResultado.atualizar(quantidade * 10, quantidade, quantidade * 10);
      alimento = comidaAleatoria();
      if (!alimento) { desenhar(); encerrar(); return; }
    } else {
      cobra.pop();
    }
    desenhar();
  }

  function desenhar() {
    ctx.fillStyle = '#0a1720';
    ctx.fillRect(0, 0, canvas.width, canvas.height);
    ctx.strokeStyle = '#203331';
    ctx.lineWidth = 1;
    for (let i = 0; i <= colunas; i++) {
      ctx.beginPath(); ctx.moveTo(i * tamanho + .5, 0); ctx.lineTo(i * tamanho + .5, canvas.height); ctx.stroke();
    }
    for (let i = 0; i <= linhas; i++) {
      ctx.beginPath(); ctx.moveTo(0, i * tamanho + .5); ctx.lineTo(canvas.width, i * tamanho + .5); ctx.stroke();
    }
    if (alimento) {
      ctx.fillStyle = '#ff6f94';
      ctx.beginPath(); ctx.arc(alimento.x * tamanho + 12, alimento.y * tamanho + 12, 9, 0, Math.PI * 2); ctx.fill();
      ctx.fillStyle = '#ffbed0'; ctx.fillRect(alimento.x * tamanho + 11, alimento.y * tamanho + 2, 3, 6);
    }
    cobra.forEach((parte, indice) => {
      ctx.fillStyle = indice === 0 ? '#d4ff7d' : indice % 2 ? '#81d568' : '#a8ef75';
      ctx.fillRect(parte.x * tamanho + 2, parte.y * tamanho + 2, tamanho - 4, tamanho - 4);
      if (indice === 0) {
        ctx.fillStyle = '#193627';
        ctx.fillRect(parte.x * tamanho + 8, parte.y * tamanho + 7, 4, 4);
        ctx.fillRect(parte.x * tamanho + 16, parte.y * tamanho + 7, 4, 4);
      }
    });
  }

  const direcoes = {
    ArrowUp: [0, -1], w: [0, -1], W: [0, -1],
    ArrowDown: [0, 1], s: [0, 1], S: [0, 1],
    ArrowLeft: [-1, 0], a: [-1, 0], A: [-1, 0],
    ArrowRight: [1, 0], d: [1, 0], D: [1, 0]
  };
  document.addEventListener('keydown', evento => {
    if (Object.prototype.hasOwnProperty.call(direcoes, evento.key) && rodando) {
      evento.preventDefault();
      mudarDirecao(...direcoes[evento.key]);
    }
  });
  document.querySelectorAll('.touch-button').forEach(toque => {
    toque.addEventListener('pointerdown', evento => {
      evento.preventDefault();
      const opcao = { up: [0, -1], down: [0, 1], left: [-1, 0], right: [1, 0] }[toque.dataset.action];
      if (opcao) mudarDirecao(...opcao);
    });
  });
  botao.addEventListener('click', reiniciar);
  cobra = [{ x: 8, y: 10 }, { x: 7, y: 10 }, { x: 6, y: 10 }];
  alimento = comidaAleatoria();
  desenhar();
})();
