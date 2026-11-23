# Publicação no GitHub e entrega do Arcade Mania

Este é um guia para **Windows + XAMPP + Git**. Os comandos são executados no terminal do VS Code (PowerShell ou Git Bash); não devem ser digitados no navegador nem no phpMyAdmin.

## 1. Antes de publicar: configurar e testar

1. Extraia o ZIP para `C:\xampp\htdocs\arcade-mania`.
2. Abra o **XAMPP Control Panel**, inicie **Apache** e **MySQL**.
3. Acesse `http://localhost/phpmyadmin`, use **Importar** e escolha `C:\xampp\htdocs\arcade-mania\database\arcade_mania.sql`.
4. No navegador, visite `http://localhost/arcade-mania/` e identifique um jogador.
5. Acesse `http://localhost/arcade-mania/tests/testar_poo.php`: todos os testes devem passar.
6. Jogue Cobrinha, Nave e Tetris; confirme o ranking em `http://localhost/arcade-mania/ranking.php`.
7. Preencha nome, RA e autoria nos cabeçalhos de **todas as classes** e no `README.md`.

Se aparecer erro de banco, confira se o MySQL está ativo, se as tabelas foram importadas e se usuário/porta/senha em `config/conexao.php` correspondem ao ambiente. Nunca publique sua senha pessoal.

## 2. Criar repositório público

1. Faça login em [github.com](https://github.com/).
2. Clique em **New repository** (Novo repositório).
3. Nome sugerido: `arcade-mania`.
4. Selecione **Public** (Público).
5. **Não** marque a criação automática de README, `.gitignore` ou licença, pois o projeto já contém README e `.gitignore`.
6. Clique em **Create repository** e copie o endereço HTTPS no formato `https://github.com/SEU-USUARIO/arcade-mania.git`.

## 3. Enviar os arquivos pelo terminal

Abra a pasta `C:\xampp\htdocs\arcade-mania` no VS Code e use **Terminal → Novo Terminal**. Se o Git não estiver instalado, instale **Git for Windows** e reabra o terminal.

```bash
git --version
git config --global user.name "SEU NOME REAL"
git config --global user.email "SEU-EMAIL-CONFIGURADO-NO-GITHUB"
git init
git branch -M main
git add .
git status
git commit -m "chore: adicionar estrutura inicial do Arcade Mania"
git remote add origin https://github.com/SEU-USUARIO/arcade-mania.git
git push -u origin main
```

**Substitua** `SEU-USUARIO` e os dados de identificação pelos reais. Esse commit inicial representa a importação da base do projeto; **não atribua a ele a implementação individual de outros integrantes**. O GitHub pode solicitar autenticação pelo navegador ou credenciais aceitas pelo Git Credential Manager (não use a senha da sua conta como senha de Git).

Se já existir um repositório Git local, não repita `git init`; se já existir `origin`, use `git remote -v` para conferir antes de configurar.

## 4. Como os quatro integrantes devem colaborar de verdade

1. O dono do repositório adiciona os três colegas em **Settings → Collaborators** (a localização da opção pode variar).
2. Cada colega aceita o convite, clona o repositório em sua máquina e cria uma branch para suas contribuições.
3. Cada um **revê, testa, ajusta e registra os arquivos que são sua responsabilidade**, com commits próprios; o objetivo é que o histórico reflita o trabalho efetivamente realizado.
4. Enviem as branches e utilizem **Pull Requests** para integrar as mudanças à `main`.
5. Se dois integrantes mudarem a mesma classe, indiquem ambos no cabeçalho e documentem os commits.

Exemplo para quem vai desenvolver/revisar os jogos:

```bash
git clone https://github.com/SEU-USUARIO/arcade-mania.git
cd arcade-mania
git switch -c feat/revisao-jogos
# Faça aqui suas alterações reais nos jogos e testes.
git add classes/JogoCobrinha.php classes/JogoNave.php classes/JogoTetris.php js/
git commit -m "feat: revisar regras e interatividade dos tres jogos"
git push -u origin feat/revisao-jogos
```

Em seguida, abra o repositório no GitHub e clique em **Compare & pull request** para revisar e integrar a branch.

**Importante:** um arquivo pronto no ZIP não prova quem o escreveu. A avaliação pede autoria coerente com o código e o histórico de commits. Os nomes/RAs só podem ser preenchidos com a autoria verdadeira e cada colega deve contribuir de forma verificável.

## 5. Atualizações posteriores

No terminal, dentro da pasta do projeto:

```bash
git status
git add .
git commit -m "fix: corrigir testes e detalhes da interface"
git push origin main
```

Se trabalham com Pull Requests, façam esses commits na branch individual e integrem antes de marcar a versão final.

## 6. Criar a tag obrigatória SOMENTE após os testes

Confirme que todos os ajustes dos colegas estão na `main` e execute:

```bash
git switch main
git pull origin main
git status
git tag entrega-final
git push origin entrega-final
git rev-parse HEAD
```

A saída de `git rev-parse HEAD` é o **hash do commit** entregue. Salve esse valor. Verifique no GitHub em **Tags** se `entrega-final` aparece. **Não faça a tag antes de concluir os testes** e evite alterá-la depois da submissão. O professor considera a versão marcada pela tag.

## 7. Entrega no Moodle

**Um único integrante** abre a atividade do tipo **Tarefa (texto online)** e envia:

- Nomes completos e RAs dos integrantes.
- Descrição geral do sistema (máximo 10 linhas).
- Link público do repositório.
- Tag `entrega-final` e hash do commit.
- Tabela de técnicas de POO e de autoria (copiar do README depois de preencher).

Há um texto-base em `MODELO_MOODLE.txt`. Confira se o link do GitHub funciona em janela anônima e se os commits dos integrantes aparecem corretamente.

## Se ocorrer um erro comum

| Sintoma | Verificação |
| --- | --- |
| `git is not recognized` | Instalar Git for Windows; reiniciar o terminal |
| `remote origin already exists` | Conferir `git remote -v`; não adicionar origin duas vezes |
| `src refspec main does not match any` | Confirmar `git status` e fazer o primeiro commit |
| `rejected (fetch first)` | O remoto já contém commits; integrar as alterações antes de enviar |
| `Authentication failed` | Reautorizar a conta com o Git Credential Manager/GitHub |
| `404` na página do projeto | Conferir pasta dentro de `htdocs` e porta do Apache |
| `could not find driver` | Ativar `pdo_mysql` no PHP do XAMPP e reiniciar o Apache |
| Ranking vazio | Concluir uma partida e verificar se `acoes/finalizar.php` salvou no MySQL |

**GitHub guarda o código, mas não executa o PHP/MySQL pelo GitHub Pages.** Para executar os jogos no trabalho acadêmico, utilize XAMPP (ou uma hospedagem compatível com PHP e MySQL).
