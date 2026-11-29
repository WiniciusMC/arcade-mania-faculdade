# Como contribuir com o Arcade Mania

Este repositório pertence ao grupo responsável pelo trabalho acadêmico **Arcade Mania**.
As contribuições devem ser reais, testadas e registradas no Git.

## Preparação (uma vez por computador)

1. Instale Git, VS Code e XAMPP.
2. Clone o repositório na pasta `C:\xampp\htdocs`:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/WiniciusMC/arcade-mania-faculdade.git
cd arcade-mania-faculdade
```

3. Abra a pasta no VS Code, inicie Apache e MySQL no XAMPP e importe `database/arcade_mania.sql` pelo phpMyAdmin.
4. Abra `http://localhost/arcade-mania-faculdade/` para testar o projeto.

## Fluxo para cada melhoria

1. Atualize a branch principal e crie uma branch própria:

```powershell
git switch main
git pull origin main
git switch -c feat/minha-melhoria
```

2. Modifique apenas os arquivos necessários no VS Code.
3. Teste o projeto no navegador; quando alterar PHP de POO, execute `tests/testar_poo.php`.
4. Confira as modificações e registre um commit descritivo:

```powershell
git status
git diff
git add caminho/do/arquivo
git commit -m "feat: descrever a melhoria realizada"
git push -u origin feat/minha-melhoria
```

5. No GitHub, abra um **Pull Request** da sua branch para `main`. Descreva o que mudou e como testou.
6. Aguarde a revisão antes de integrar à `main`. Se houver conflito, peça ajuda ao grupo antes de sobrescrever arquivos.

## Regras do grupo

- **Cada pessoa usa sua própria conta GitHub e sua própria identificação do Git.**
- Não altere arquivos de colegas sem combinar antes.
- Não envie senhas, arquivos `.env`, dados pessoais, backups ou arquivos temporários.
- Os cabeçalhos de classes devem informar os autores reais e seus RAs.
- Não invente commits nem atribua trabalho a quem não participou.
- Não envie alterações diretamente para `main` quando o grupo estiver trabalhando por branches.
- A tag `entrega-final` só deve ser criada após testes e aprovação da versão de entrega.
