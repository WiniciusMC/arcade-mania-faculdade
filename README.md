# 🎮 Arcade Mania — Fliperama Virtual

Projeto acadêmico desenvolvido em **PHP com Programação Orientada a Objetos (POO)**, HTML, CSS, JavaScript e MySQL.

## Descrição geral do sistema (até 10 linhas)

Arcade Mania é um fliperama virtual com três jogos: Cobrinha, Nave Espacial e Tetris.  
O jogador informa seu nome, escolhe um jogo e participa de partidas interativas no navegador.  
O JavaScript controla os movimentos, as colisões e os eventos dos jogos.  
O PHP utiliza classes orientadas a objetos para validar e calcular as pontuações.  
Os resultados são armazenados no MySQL e apresentados em rankings por jogo.  
O sistema também permite consultar o histórico recente do jogador identificado.

## Tecnologias

- PHP 8.1+ (POO), PDO MySQL
- HTML5, CSS3, JavaScript (Canvas 2D)
- MySQL ou MariaDB (XAMPP)
- Git e GitHub

## Jogos disponíveis

| Jogo | Como pontua |
| --- | --- |
| Cobrinha | 10 pontos por alimento coletado |
| Nave Espacial | 20 pontos por inimigo destruído |
| Tetris | 1 linha: 100; 2: 300; 3: 500; 4: 800 pontos por jogada |

## Preparação no XAMPP (Windows)

1. Instale o [XAMPP](https://www.apachefriends.org/pt_br/download.html) com PHP 8.1 ou superior.
2. Extraia **a pasta `arcade-mania`** para `C:\xampp\htdocs\arcade-mania` (verifique se não ficou uma pasta `arcade-mania` dentro de outra).
3. No painel do XAMPP, clique em **Start** para **Apache** e **MySQL**.
4. Abra `http://localhost/phpmyadmin` no navegador.
5. Clique na aba **Importar**, selecione `database/arcade_mania.sql` e execute. O arquivo cria o banco e suas tabelas.
6. Abra `http://localhost/arcade-mania/` e informe um nome de jogador.
7. Jogue e confira `http://localhost/arcade-mania/ranking.php`.

> **Banco padrão:** host `127.0.0.1`, porta `3306`, banco `arcade_mania`, usuário `root` e senha vazia. Se seu XAMPP usa outras credenciais ou porta, configure as variáveis `ARCADE_DB_HOST`, `ARCADE_DB_PORT`, `ARCADE_DB_NAME`, `ARCADE_DB_USER` e `ARCADE_DB_PASSWORD` no ambiente local. **Não publique senhas no GitHub.**

> Se o Apache usar a porta 8080, substitua `localhost` por `localhost:8080` nos links. É necessário abrir pelo servidor PHP; o projeto não funciona abrindo `index.php` como arquivo local.

## Estrutura de pastas

```text
arcade-mania/
├── index.php                  # Identificação e catálogo dos jogos
├── ranking.php                # Ranking por jogo e histórico do participante
├── classes/
│   ├── Jogo.php               # Classe abstrata
│   ├── JogoCobrinha.php       # Herança e pontuação da Cobrinha
│   ├── JogoNave.php           # Herança e pontuação da Nave
│   ├── JogoTetris.php         # Herança e pontuação do Tetris
│   ├── Jogador.php            # Dados encapsulados do jogador
│   ├── Fliperama.php          # Gestão de jogos e partidas
│   └── PontuacaoInvalidaException.php
├── jogos/
│   ├── _estrutura.php         # Layout compartilhado das páginas de jogos
│   ├── cobrinha.php
│   ├── nave.php
│   └── tetris.php
├── acoes/
│   ├── identificar.php        # Identificação do jogador
│   ├── finalizar.php          # Registro e cálculo de pontuação em PHP
│   └── sair.php               # Encerramento de identificação
├── config/
│   ├── bootstrap.php          # Sessão, autoload e funções auxiliares
│   └── conexao.php           # PDO MySQL
├── css/estilo.css
├── js/
│   ├── jogo-comum.js          # Envio dos resultados ao PHP
│   ├── cobrinha.js
│   ├── nave.js
│   └── tetris.js
├── database/arcade_mania.sql  # Criação do banco e das tabelas
├── tests/testar_poo.php      # Teste de polimorfismo e exceção
├── GUIA_GITHUB.md            # Passo a passo de publicação e trabalho em grupo
└── MODELO_MOODLE.txt         # Modelo da submissão da faculdade
```

## Planejamento de POO

**Classes:** `Jogo`, `JogoCobrinha`, `JogoNave`, `JogoTetris`, `Jogador`, `Fliperama`, `PontuacaoInvalidaException`.

- **Classe-base:** `Jogo` define `calcularPontuacao(array $estatisticas): int` como método abstrato.
- **Especializações:** as três subclasses definem uma regra própria de pontos.
- **Ponto de polimorfismo:** `Fliperama::calcularPontos(Jogo $jogo, array $estatisticas)` chama o método de pontuação do objeto recebido pelo tipo-base `Jogo`.
- **Erro de domínio:** uma contagem negativa, ausente ou inválida lança `PontuacaoInvalidaException`; a ação `finalizar.php` captura a exceção e envia uma resposta informativa.

## Tabela das técnicas de POO obrigatórias

| Técnica | Arquivo ou classe | Demonstração no código |
| --- | --- | --- |
| Classe abstrata | `classes/Jogo.php` | `abstract class Jogo` e método `abstract calcularPontuacao()` |
| Herança | `classes/JogoCobrinha.php`, `JogoNave.php`, `JogoTetris.php` | As três classes utilizam `extends Jogo` |
| Polimorfismo real | `classes/Fliperama.php` | `calcularPontos(Jogo $jogo, ...)` invoca `$jogo->calcularPontuacao()` em objetos distintos |
| Encapsulamento | `classes/Jogo.php`, `classes/Jogador.php`, `classes/Fliperama.php` | Atributos `private` / `protected` e getters/setters |
| Exceção personalizada | `classes/PontuacaoInvalidaException.php`, `classes/Jogo.php`, `acoes/finalizar.php` | `extends Exception`, `throw`, `try/catch` |
| Constantes com função real | `classes/JogoCobrinha.php`, `JogoNave.php`, `JogoTetris.php` | Valores fixos usados para calcular a pontuação |
| Factory / Singleton (extra) | Não aplicado | Opcional segundo o enunciado |

**Teste de POO (não precisa de banco):** acesse `http://localhost/arcade-mania/tests/testar_poo.php`.
O teste verifica cálculo polimórfico para os três jogos e tratamento da exceção personalizada.

## Autoria por integrante — PREENCHER COM DADOS REAIS

> **Antes da entrega:** troque os campos abaixo e os cabeçalhos dos sete arquivos em `classes/` pelos **nomes verdadeiros e RAs**. Cada integrante deve criar os commits referentes às suas próprias implementações; não simule autoria.

| Integrante | RA | Classes / arquivos sob responsabilidade |
| --- | --- | --- |
| **[NOME 1]** | **[RA 1]** | `classes/Jogo.php`, `classes/PontuacaoInvalidaException.php` |
| **[NOME 2]** | **[RA 2]** | `classes/JogoCobrinha.php`, `classes/JogoNave.php`, `classes/JogoTetris.php`, `js/cobrinha.js`, `js/nave.js`, `js/tetris.js` |
| **[NOME 3]** | **[RA 3]** | `classes/Jogador.php`, `classes/Fliperama.php`, `acoes/`, `database/`, `config/conexao.php` |
| **[NOME 4]** | **[RA 4]** | `index.php`, `ranking.php`, `jogos/`, `css/`, integração visual |

Arquivos compartilhados (por exemplo `config/bootstrap.php`, `js/jogo-comum.js`, testes e este README) devem ter seus responsáveis efetivos documentados pelos integrantes que os modificarem.

## Testes manuais antes de enviar

- [ ] Apache e MySQL iniciam sem erros.
- [ ] Tabelas `jogadores` e `partidas` existem.
- [ ] É possível identificar um jogador e trocar de jogador.
- [ ] `tests/testar_poo.php` indica **TODOS OS TESTES PASSARAM**.
- [ ] A Cobrinha se move, coleta alimentos e termina corretamente.
- [ ] A Nave se move, atira, registra inimigos destruídos e termina ao perder vidas.
- [ ] O Tetris move, gira, encaixa peças, limpa linhas e encerra quando a pilha alcança o topo.
- [ ] O resultado de cada jogo é salvo no banco.
- [ ] O ranking lista pontuações dos três jogos separadamente.
- [ ] O histórico exibe as partidas recentes do jogador identificado.
- [ ] A interface funciona em computador e celular.
- [ ] Os sete cabeçalhos de classes e a tabela de autoria estão preenchidos.
- [ ] Cada integrante realizou commits reais, associados a sua própria conta.
- [ ] O repositório está público e a tag `entrega-final` aponta para a versão testada.

## Atenção sobre pontuações

Os jogos são executados no navegador, que envia as estatísticas ao servidor. O PHP **valida os tipos, aplica os pontos de cada subclasse e grava a partida**, porém os dados do navegador não são à prova de adulteração. Esse modelo é apropriado para uma demonstração acadêmica de POO, mas não para torneios competitivos com segurança anti-fraude.

## Entrega

Depois de testar, siga o arquivo [`GUIA_GITHUB.md`](GUIA_GITHUB.md). **Somente um integrante envia no Moodle** o nome de todos, descrição de até 10 linhas, link do repositório, tag/commit da versão entregue, tabela de técnicas e autoria, conforme solicitado pelo professor.
