# Arcade Mania - Regras dos três jogos

**Responsável pela revisão deste documento:** Renata Catarine Caldas de Medeiros  
**RA:** 2026106090015  
**Atividade em dupla:** Renata acompanha Mikael na compreensão das regras e da integração com o PHP.

## Cobrinha

**Arquivos:** `js/cobrinha.js` e `classes/JogoCobrinha.php`.

- O jogador controla uma cobra dentro de um tabuleiro.
- Setas ou teclas W, A, S, D mudam a direção sem permitir inversão imediata sobre o próprio corpo.
- Coletar alimento aumenta o tamanho da cobra e a contagem `alimentos`.
- Uma colisão com a parede ou com o corpo encerra a partida.
- Regra de pontuação no PHP: **10 pontos por alimento**.
- Na versão local de referência, a tecla **P** pausa e retoma o movimento da cobra.

## Nave espacial

**Arquivos:** `js/nave.js` e `classes/JogoNave.php`.

- Setas esquerda/direita ou teclas A/D movimentam a nave.
- A barra de espaço dispara projéteis contra os inimigos.
- Cada inimigo atingido aumenta a contagem `inimigos`.
- A nave começa com três vidas, e novas ondas surgem quando os inimigos são eliminados.
- Regra de pontuação no PHP: **20 pontos por inimigo destruído**.

## Tetris

**Arquivos:** `js/tetris.js` e `classes/JogoTetris.php`.

- O tabuleiro possui **10 colunas e 20 linhas**, com peças que caem progressivamente.
- Setas laterais movem; seta para cima ou X gira; seta para baixo acelera; espaço realiza queda imediata.
- As linhas completas são removidas; o jogo guarda separadamente quantas jogadas eliminaram uma, duas, três ou quatro linhas.
- Regras de pontuação no PHP:

| Linhas na mesma jogada | Pontos |
| --- | ---: |
| 1 | 100 |
| 2 | 300 |
| 3 | 500 |
| 4 | 800 |

## Integração entre JavaScript e PHP

O navegador envia as estatísticas de cada jogo, mas o PHP recalcula o total utilizando `calcularPontuacao()`. Isso permite demonstrar herança e polimorfismo no servidor em vez de armazenar somente um placar calculado em JavaScript.

## Revisão individual sugerida

Abrir os três arquivos JavaScript e conferir movimentos, colisões e dados enviados ao PHP. Conferir as regras nas subclasses PHP. Em caso de divergência, registrar o ajuste necessário para o grupo; não declarar testes que não foram executados.
