# Arcade Mania - Manual da interface e navegação

**Responsável pela revisão deste documento:** Elza Marissa Vasconcelos Domiense  
**RA:** 2026106090010  
**Área:** interface HTML/CSS e integração visual.

## Página inicial

A página `index.php` apresenta a identidade visual do Arcade Mania, um formulário para informar o nome do jogador, um catálogo com três jogos e links para o ranking. Cada jogo possui um card com nome, descrição, nível de dificuldade e ação para iniciar.

## Como navegar pelo sistema

1. Abrir o endereço local do projeto usando o XAMPP.
2. Informar o nome e clicar em **Entrar**.
3. Localizar a seção de jogos e escolher **Cobrinha**, **Nave Espacial** ou **Tetris**.
4. Na página do jogo, ler as instruções, iniciar a partida e utilizar os controles disponíveis.
5. Após terminar, consultar a pontuação e acessar o ranking.
6. No ranking, alternar as abas para visualizar os melhores resultados de cada jogo.

## Arquivos que formam a interface

| Arquivo ou pasta | Uso na apresentação |
| --- | --- |
| `index.php` | Página principal, cadastro por nome e catálogo. |
| `jogos/cobrinha.php` | Página da Cobrinha. |
| `jogos/nave.php` | Página da Nave Espacial. |
| `jogos/tetris.php` | Página do Tetris. |
| `jogos/_estrutura.php` | Elementos reutilizados nas páginas dos jogos. |
| `ranking.php` | Consulta de pontuações e histórico. |
| `css/estilo.css` | Cores, tipografia, disposição e adaptação da interface. |

## Recomendações de experiência e acessibilidade

- Utilizar rótulos legíveis para botões, formulários e ações.
- Conferir contraste suficiente entre texto, plano de fundo e botões.
- Garantir que os links de navegação levem às telas corretas.
- Testar navegação por teclado, incluindo o destaque de foco.
- Observar o comportamento da interface em tela pequena e em monitor comum.
- Deixar mensagens de erro ou sucesso visíveis sem prejudicar a partida.

## Checklist de revisão

- [ ] A página inicial exibe os três cards.
- [ ] O formulário aceita nome válido e exibe mensagens apropriadas.
- [ ] É possível iniciar os três jogos.
- [ ] Botões, links e abas respondem corretamente.
- [ ] A tela do ranking apresenta os dados quando existem partidas.
- [ ] A interface foi conferida em mais de um tamanho de tela.

Os itens acima são critérios de conferência. Só marque como realizados os testes que você efetivamente executou.
