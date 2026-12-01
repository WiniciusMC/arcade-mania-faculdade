# Arcade Mania - Arquitetura de Programação Orientada a Objetos

**Responsável pela revisão deste documento:** Winicius Mestre Carvalho  
**RA:** 2023106090025  
**Tema:** organização das classes e requisitos acadêmicos.

## Objetivo da arquitetura

O Arcade Mania é um fliperama virtual com três jogos interativos. A interface apresenta os jogos e o JavaScript controla suas ações no navegador. O PHP organiza as regras de pontuação em classes orientadas a objetos, identifica jogadores, registra partidas e consulta os resultados em um banco MySQL/MariaDB.

## Classes e responsabilidades

| Classe PHP | Responsabilidade |
| --- | --- |
| `Jogo` | Classe abstrata com nome, identificador e contrato de cálculo de pontuação. |
| `JogoCobrinha` | Converte a quantidade de alimentos coletados em pontos. |
| `JogoNave` | Converte inimigos destruídos em pontos. |
| `JogoTetris` | Pontua combinações de linhas eliminadas simultaneamente. |
| `Jogador` | Encapsula identificação e nome do participante. |
| `Fliperama` | Disponibiliza os jogos, realiza cálculo polimórfico e registra as partidas. |
| `PontuacaoInvalidaException` | Representa erro de pontuação de negócio. |

## Onde estão as técnicas exigidas

1. **Abstração:** `classes/Jogo.php` declara `abstract class Jogo` e o método abstrato `calcularPontuacao(array $estatisticas): int`.
2. **Herança:** as três classes de jogos estendem `Jogo`.
3. **Polimorfismo real:** `Fliperama::calcularPontos(Jogo $jogo, array $estatisticas)` recebe um objeto do tipo base e chama a implementação própria da subclasse.
4. **Encapsulamento:** atributos de objeto são privados ou protegidos. A leitura e a alteração de informações são controladas pelos métodos das classes.
5. **Exceção personalizada:** `PontuacaoInvalidaException` estende `Exception`; o processamento de uma partida faz tratamento em `acoes/finalizar.php`.
6. **Constantes:** regras fixas de pontos estão definidas nas subclasses, que as utilizam no cálculo.

## Fluxo de uma partida

1. A página `index.php` recebe o nome do jogador.
2. A ação `acoes/identificar.php` procura ou cadastra o nome no banco e guarda a identificação na sessão.
3. O jogador abre uma página de `jogos/` e joga no navegador.
4. O arquivo `js/jogo-comum.js` envia os dados finais para `acoes/finalizar.php`.
5. `Fliperama` seleciona o jogo e aplica as regras da classe apropriada.
6. A pontuação é gravada na tabela `partidas` e fica disponível em `ranking.php`.

## Como revisar antes de publicar

Conferir no projeto as assinaturas dos métodos citados, a presença das três subclasses e a chamada polimórfica em `Fliperama.php`. Não registrar autoria de uma classe apenas por publicar esta documentação.
