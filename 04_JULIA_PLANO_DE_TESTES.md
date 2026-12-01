# Arcade Mania - Plano de testes e critérios de aceite

**Responsável pela revisão deste documento:** Julia Mendonça Couto  
**RA:** 2026106090033  
**Área:** testes, ranking e documentação.

## Objetivo

Organizar verificações que permitam demonstrar funcionamento dos três jogos e as técnicas de Programação Orientada a Objetos solicitadas na atividade.

## Testes de PHP/POO

Acessar `http://localhost/arcade-mania-faculdade/tests/testar_poo.php` (o caminho depende do nome da pasta em `htdocs`). Conferir as mensagens exibidas no teste automatizado e o resultado final.

| Caso | Condição de teste | Resultado esperado |
| --- | --- | --- |
| P01 | Cobrinha recebe 5 alimentos | 50 pontos |
| P02 | Nave recebe 5 inimigos abatidos | 100 pontos |
| P03 | Tetris recebe simples=1, duplas=1, triplas=0, tetris=1 | 1.200 pontos |
| P04 | Cobrinha recebe contagem negativa | `PontuacaoInvalidaException` |
| P05 | Classe `Fliperama` recebe objetos distintos da classe-base | Cálculo específico de cada subclasse |
| P06 | Inspecionar atributos das classes | Ausência de atributos públicos |

## Testes manuais dos jogos

| Caso | Ação | Resultado esperado |
| --- | --- | --- |
| J01 | Iniciar Cobrinha e coletar alimento | Placar aumenta e cobra cresce |
| J02 | Colidir Cobrinha com parede/corpo | Jogo encerra |
| J03 | Disparar e acertar inimigo na Nave | Abates e pontos aumentam |
| J04 | Perder todas as vidas da Nave | Jogo encerra |
| J05 | Girar e encaixar peças no Tetris | Peças respondem aos controles |
| J06 | Completar uma linha no Tetris | Linha desaparece e pontos aumentam |

## Testes do banco e do ranking

- Identificar um jogador com um nome válido e conferir registro em `jogadores`.
- Concluir uma partida e verificar sua existência em `partidas`.
- Abrir `ranking.php` e alternar entre Cobrinha, Nave e Tetris.
- Conferir ordenação de resultados, pontuação e exibição das partidas recentes.

## Como registrar a execução

Preencher uma tabela com data, caso, situação (**Passou / Falhou / Não executado**) e breve observação. Este documento lista **casos e resultados esperados**, não afirma que alguém os executou. Se um teste falhar, registrar o erro antes de solicitar a integração das mudanças.
