# Arcade Mania - Fluxo do jogador e persistência

**Responsável pela revisão deste documento:** Mikael Juliano Viana de Souza  
**RA:** 2026106090001  
**Atividade acompanhada por Renata Catarine Caldas de Medeiros, monitora.**

## Identificação do jogador

O jogador informa seu nome na página `index.php`. O formulário envia o nome para `acoes/identificar.php`. A classe `Jogador` aplica regras de nome e ID, e o PHP utiliza a sessão para manter a identificação durante a navegação. Se o nome já existir, o sistema recupera seu ID; caso contrário, cadastra um novo registro.

## Banco de dados

O arquivo `database/arcade_mania.sql` cria duas tabelas:

| Tabela | Campos principais | Finalidade |
| --- | --- | --- |
| `jogadores` | `id`, `nome` | Identificar o participante. |
| `partidas` | `id`, `jogador_id`, `jogo`, `pontuacao`, `data_hora` | Guardar partidas e permitir classificação. |

A coluna `partidas.jogador_id` referencia `jogadores.id`. Essa relação permite associar várias partidas ao mesmo jogador.

## Encerramento e registro da partida

1. Os eventos do jogo são acumulados pelo JavaScript.
2. `js/jogo-comum.js` envia os dados para `acoes/finalizar.php` utilizando `POST` com JSON.
3. A ação verifica a sessão do jogador, o token de segurança e o formato dos dados.
4. A classe `Fliperama` obtém o objeto de jogo correto e calcula a pontuação com POO.
5. Em caso de dados inválidos, o PHP devolve erro adequado; em caso de sucesso, registra a partida no MySQL.
6. `ranking.php` consulta os resultados, filtrando pelo jogo selecionado.

## Ranking e histórico

A consulta do ranking seleciona os **15 melhores resultados por jogo**, ordenando pontuação de forma decrescente. Para o participante identificado, a página também mostra **até 8 partidas recentes**.

## Verificações sugeridas no XAMPP

- Apache e MySQL iniciam normalmente.
- `http://localhost/phpmyadmin/` abre e apresenta `arcade_mania` com `jogadores` e `partidas`.
- O participante consegue se identificar, concluir uma partida e encontrar um registro em `partidas`.
- O ranking apresenta a pontuação na categoria correta.

**Importante:** este texto documenta o funcionamento observado no código-base; os testes devem ser realizados de verdade antes de marcar um resultado como aprovado. Nunca publicar senha de banco ou arquivo `.env`.
