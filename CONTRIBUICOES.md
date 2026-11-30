# Controle de contribuições — Arcade Mania

Este documento registra a **produção comprovável** do grupo. Não atribui autoria presumida e não cria commits em nome de ninguém.

## Aviso sobre o número de participantes

O professor informou limite de **quatro integrantes** por grupo. Há cinco nomes indicados. Confirmar por escrito a autorização para cinco, ou ajustar formalmente a composição, **antes de usar a relação na entrega do Moodle**.

## Equipe cadastrada para acompanhamento

| Nome | RA | Área proposta | Evidência de contribuição própria | Situação |
| --- | --- | --- | --- | --- |
| Winicius Mestre Carvalho | 2023106090025 | Coordenação, revisão de POO e integração | Preencher links de commits/PRs reais | A conferir |
| Renata Catarine Caldas de Medeiros | 2026106090015 | Regras de jogo e JavaScript | Preencher links de commits/PRs reais | A conferir |
| Mikael Juliano Viana de Souza | 2026106090001 | Jogador, Fliperama, banco e ações | Preencher links de commits/PRs reais | A conferir |
| Julia Mendonça Couto | 2026106090033 | Ranking, testes e documentação | Preencher links de commits/PRs reais | A conferir |
| Elza Marissa Vasconcelos Domiense | 2026106090010 | Interface HTML/CSS e integração visual | Preencher links de commits/PRs reais | A conferir; autorização de 5 membros pendente |

## Registro das entregas (preencher conforme acontecer)

| Data | Nome | Arquivos editados | Descrição objetiva da mudança | Como foi testado | Link do commit ou PR | Revisão/aprovação |
| --- | --- | --- | --- | --- | --- | --- |
| — | — | — | — | — | — | — |

## Como verificar o histórico no Git

No terminal do VS Code, na pasta do projeto, execute:

```powershell
git fetch origin --prune
git branch -r
git shortlog -sne --all --no-merges
git log --all --no-merges --format="%h | %an <%ae> | %ad | %s" --date=short
```

- `shortlog` conta commits por identidade de autor, **não mede horas, esforço ou qualidade**.
- Um commit inicial com vários arquivos não comprova a autoria individual de cada classe.
- Alterações não enviadas por `git push` **não aparecem** no GitHub.
- Se uma integrante realizou trabalho real sem commitar, deve registrar **novas alterações reais**, testes ou revisões no próprio computador e enviá-las com sua identidade. Não alterar artificialmente autoria ou datas de commits anteriores.
- Relatórios de testes e revisões podem ser evidenciados por Pull Requests ou commits de documentação, desde que correspondam a trabalho realmente feito.

## Checklist antes do Moodle

- [ ] O professor autorizou cinco integrantes, ou o grupo foi ajustado para quatro.
- [ ] Os cabeçalhos das sete classes PHP refletem os autores efetivos (nome completo e RA).
- [ ] Todas as contribuições declaradas acima têm evidência verificável.
- [ ] Todos os commits estão vinculados às identidades corretas do GitHub.
- [ ] Cada Pull Request foi testado e revisado.
- [ ] `README.md` e a tabela de técnicas correspondem à versão entregue.
- [ ] Os três jogos funcionam no XAMPP e suas partidas aparecem no MySQL.
- [ ] A tag `entrega-final` aponta para a versão realmente testada.
