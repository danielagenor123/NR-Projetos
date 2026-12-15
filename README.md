# +NR projetos

Sistema web de organização de projetos para a Plus Natural Resources (+NR), empresa multidisciplinar de engenharia e gestão de projetos.

## problema

Como é uma empresa que atua em engenharia multidisciplinar e gestão de projetos, às vezes a comunicação entre cliente e empresa ou empresa com patrocinador fica escassa por conta das diversas áreas de atuação, e em certos momentos, prazos de projetos poderão ser confundidos com outros por conta da grande demanda entre suas áreas.

## solução

Um site com um único objetivo: Organização. Todos os projetos ficam centralizados, com cliente responsável, datas, status e área de atuação, e cada tipo de usuário vê apenas o que lhe cabe.

### funcionalidades

- Cadastro de projetos: nome, descrição, cliente responsável, data de início, data de término e status (planejamento, em andamento, concluído ou atrasado).
- Áreas de atuação: mineração, gás natural e óleo, energias renováveis, petróleo, indústria pesada e fertilizantes. Ao clicar em uma área, são listados os projetos dela.
- Acesso restrito a clientes e empresa, com login.
- Dashboard para administrador e funcionário: total de projetos e quantidade em andamento, concluídos e atrasados.
- Dashboard para cliente: seus projetos, status e datas de início e fim.
- Participantes por projeto: o administrador conecta funcionários e patrocinadores a cada projeto que foi atribuido a ele.
- Gestão de usuários pelo administrador: registrar, alterar e excluir funcionários, clientes e patrocinadores.

### tipos de usuário

| Tipo | O que pode fazer |
|---|---|
| Administrador | Criar, editar e excluir projetos, alterar status, gerenciar participantes e usuários |
| Funcionário | Ver todos os projetos, e editar e alterar o status dos projetos em que trabalha |
| Cliente | Ver seus projetos, status e datas |
| Patrocinador | Ver os projetos dos quais participa, com status e prazos. Não cria, edita, exclui nem altera status, e não vê o orçamento |
OBS: O status "atrasado" não é guardado no banco: é calculado quando `data_fim` já passou e o projeto não está concluído.

## tecnologias

PHP (padrão MVC), HTML, CSS, JavaScript e MySQL.

## estrutura

 ```

config - conexão com o banco
models - acesso aos dados
controllers - lógica de cada tela
middleware - autenticação e permissões
services - regras de negócio
router - rotas (web.php)
views - telas
database - banco.sql, seed.php e seed.sql
public - index.php

 ```

## instalação

Pré-requisitos: PHP 8.1 ou superior (com as extensões `pdo_mysql` e `mbstring`) e MySQL.

## instalação

Pré-requisitos: PHP 8.1 ou superior (com as extensões `pdo_mysql` e `mbstring`) e MySQL.

1. Clone o repositório e entre na pasta:

   ```bash
   git clone https://github.com/danielagenor123/NR-projetos.git
   cd NR-projetos
   ```

2. Copie `config/database.exemplo.php` para `config/database.php` e ajuste usuário e senha do MySQL, se necessário.

3. Crie o banco de dados:

   Execute um dos comandos abaixo no terminal, a partir da pasta raiz do projeto:

   **Opção 1:**

   ```bash
   mysql -u root -p < database/banco.sql
   ```

   **Opção 2 (alternativa):**

   ```bash
   mysql -u root -p -e "source database/banco.sql"
   ```
4. Crie os quatro usuários padrão de teste:

   ```bash
   php database/seed.php
   ```
5. Importe os dados complementares de demonstração (13 usuários adicionais, 4 projetos e seus relacionamentos):

   ```bash
   mysql -u root -p nr_projetos < database/seed.sql
   ```
6. Suba o servidor:

   ```bash
   php -S localhost:8000 -t public
   ```
7. Acesse:

   `http://localhost:8000`

## forma de entrar

| Tipo | E-mail | Senha |
|---|---|---|
| Administrador | admin@nr.com | admin123 |
| Funcionário | funcionario@nr.com | func123 |
| Cliente | cliente@nr.com | cliente123 |
| Patrocinador | patrocinador@nr.com | patro123 |

Observação: as credenciais acima são destinadas apenas a testes.

## segurança

- Senhas armazenadas com `password_hash()` e verificadas com `password_verify()`.
- Consultas ao banco com PDO e prepared statements.

windows com xampp: se o terminal não reconhecer o comando `php`, adicione `C:\xampp\php` ao PATH do Windows.
se não der certo, tente:`$env:Path += ";C:\xampp\php"`

## telas do sistema

### Login
![Tela de login](assets/imagens/login.png)

### Dashboard
![Painel](assets/imagens/painelADM.png)

### Gerenciamento de usuários
![Gerenciamento de usuários](assets/imagens/usuarios.png)

## histórico de desenvolvimento

Abaixo estão alguns registros das etapas de desenvolvimento do projeto.

### Etapa 1 — Fundação
![Etapa 1](assets/desenvolvimento/etapa1.png)

### Etapa 2
![Etapa 2](assets/desenvolvimento/etapa2.png)

### Etapa 3
![Etapa 3](assets/desenvolvimento/etapa3.png)

### Etapa 4
![Etapa 4](assets/desenvolvimento/etapa4.png)

### Etapa 5
![Etapa 5](assets/desenvolvimento/etapa5.png)
