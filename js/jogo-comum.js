/* Integração comum: envia o resultado do jogo ao PHP, sem calcular pontos no servidor pelo JS. */
(() => {
  'use strict';
  const pagina = document.querySelector('.game-page');
  if (!pagina) return;

  const placar = document.getElementById('score-value');
  const estatisticaPrincipal = document.getElementById('stat-primary');
  const estatisticaSecundaria = document.getElementById('stat-secondary');
  const sobreposicao = document.getElementById('game-overlay');
  const painel = document.getElementById('result-panel');
  const resultado = document.getElementById('result-value');
  const status = document.getElementById('result-status');
  const botao = document.getElementById('start-button');

  function atualizar(pontos, principal, secundario) {
    placar.textContent = String(pontos);
    estatisticaPrincipal.textContent = String(principal);
    estatisticaSecundaria.textContent = String(secundario);
  }

  function iniciarVisual() {
    sobreposicao.hidden = true;
    painel.hidden = true;
    botao.textContent = '↻ RECOMEÇAR PARTIDA';
  }

  async function finalizar(estatisticas, pontosLocais) {
    sobreposicao.hidden = false;
    sobreposicao.querySelector('strong').textContent = 'FIM DE JOGO!';
    sobreposicao.querySelector('small').textContent = 'Você pode jogar novamente.';
    sobreposicao.querySelector('.overlay-icon').textContent = '★';
    resultado.textContent = `${pontosLocais} PONTOS`;
    status.textContent = 'Registrando sua pontuação...';
    painel.hidden = false;

    try {
      const resposta = await fetch('../acoes/finalizar.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        credentials: 'same-origin',
        body: JSON.stringify({
          jogo: pagina.dataset.jogo,
          csrf: pagina.dataset.csrf,
          estatisticas
        })
      });
      const dados = await resposta.json();
      if (!resposta.ok || !dados.sucesso) {
        throw new Error(dados.mensagem || 'Ocorreu um problema ao salvar a partida.');
      }
      resultado.textContent = `${dados.pontos} PONTOS`;
      status.textContent = '✓ Pontuação salva! Confira o ranking.';
    } catch (erro) {
      status.textContent = `Não foi possível salvar: ${erro.message}`;
    }
  }

  window.ArcadeResultado = { atualizar, iniciarVisual, finalizar };
})();
