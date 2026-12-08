
<div align="center">

# 🖥️ LogiTech Sistemas

### Sistema de Gerenciamento de Chamados de TI

Aplicação web para registrar, organizar e acompanhar chamados de suporte técnico, desenvolvida em PHP com arquitetura MVC e banco de dados PostgreSQL.

![PHP](https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?style=for-the-badge&logo=postgresql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-885630?style=for-the-badge&logo=composer&logoColor=white)
![MVC](https://img.shields.io/badge/Arquitetura-MVC-24292F?style=for-the-badge)

[Sobre](#-sobre-o-projeto) •
[Funcionalidades](#-funcionalidades) •
[Arquitetura](#-arquitetura-mvc) •
[Instalação](#-instalação-e-execução) •
[Rotas](#-rotas-da-aplicação) •
[Segurança](#-segurança)

</div>

---

## 📖 Sobre o projeto

O **LogiTech Sistemas** é um sistema de gerenciamento de chamados de tecnologia da informação (TI), criado com o objetivo de centralizar solicitações de suporte e facilitar o acompanhamento de problemas técnicos.

Por meio da interface web, é possível cadastrar chamados, definir prioridades, acompanhar o andamento das solicitações, atualizar informações e excluir registros. O projeto também disponibiliza rotas para consulta de técnicos e de chamados em formato JSON.

A aplicação foi desenvolvida com **PHP puro**, sem frameworks, utilizando o padrão **MVC (Model–View–Controller)** para separar as responsabilidades do código, o PDO para acesso ao PostgreSQL e o Composer para o carregamento automático de classes.

---

## 🚀 Funcionalidades

### Gerenciamento de chamados

| Funcionalidade | Descrição |
| :--- | :--- |
| ➕ Cadastro | Registra chamados com título, descrição e prioridade. |
| 📋 Listagem | Apresenta os chamados cadastrados, do mais recente ao mais antigo. |
| ✏️ Edição | Permite alterar título, descrição, prioridade e status. |
| 🗑️ Exclusão | Remove chamados mediante confirmação na interface. |
| 🔎 Filtros | Exibe chamados por status ou todos os registros. |
| 🔔 Notificações | Exibe mensagens de sucesso e erros de validação. |
| 📄 Consulta JSON | Disponibiliza os dados dos chamados em formato JSON. |

### Consulta de técnicos

- Listagem de técnicos em JSON.
- Consulta filtrada pela situação de atividade.
- Rotas básicas de página inicial e perfil do técnico.
- Estrutura de relacionamento entre chamados e técnicos no banco de dados.

> O CRUD visual é voltado aos chamados. As rotas de técnicos são recursos de consulta e páginas básicas.

### Prioridades dos chamados

| Prioridade | Finalidade |
| :--- | :--- |
| 🟢 Baixa | Solicitações de menor urgência. |
| 🟡 Média | Solicitações de prioridade intermediária. |
| 🔴 Alta | Solicitações que exigem maior atenção. |

### Status dos chamados

| Status | Descrição |
| :--- | :--- |
| 🔵 Aberto | Solicitação registrada, aguardando atendimento. |
| 🟠 Em Andamento | Solicitação em processo de atendimento. |
| 🟢 Concluído | Solicitação finalizada. |

---

## 🛠️ Tecnologias utilizadas

<div align="center">

<img src="https://skillicons.dev/icons?i=php,postgres,html,css,js,git,github,vscode" />

</div>

<br>

| Tecnologia | Aplicação no projeto |
| :--- | :--- |
| **PHP 8.4+** | Regras de negócio, controle de rotas e processamento dos formulários. |
| **PostgreSQL** | Armazenamento dos chamados e técnicos. |
| **PDO** | Comunicação com o banco de dados e consultas parametrizadas. |
| **HTML5** | Estrutura das páginas e formulários. |
| **CSS3** | Estilização da interface. |
| **JavaScript** | Confirmação de exclusão na interface. |
| **Composer / PSR-4** | Carregamento automático e organização das classes PHP. |
| **MVC** | Separação entre dados, apresentação e controle da aplicação. |
| **Git e GitHub** | Controle de versão e armazenamento do código-fonte. |

---

## 🏗️ Arquitetura MVC

O projeto utiliza o padrão de arquitetura **Model–View–Controller**, que permite organizar o código em diferentes camadas, facilitando sua manutenção, compreensão e evolução.

Também utiliza um **Front Controller**, responsável por centralizar as requisições e encaminhá-las ao controlador correspondente.

```mermaid
flowchart TD
    A[Navegador] --> B[Front Controller - index.php]
    B --> C[Controller]
    C --> D[Model]
    D <--> E[(PostgreSQL)]
    D --> C
    C --> F[View]
    F --> G[Interface HTML]
    C --> H[Resposta JSON ou redirecionamento]
```

### Responsabilidades de cada camada

| Camada | Responsabilidade |
| :--- | :--- |
| **Model** | Executar consultas e manipular registros no banco de dados. |
| **View** | Renderizar páginas, formulários, tabelas e mensagens. |
| **Controller** | Receber requisições, validar entradas e coordenar Models e Views. |
| **Core** | Fornecer recursos reutilizáveis de renderização, escape HTML e CSRF. |
| **Config** | Centralizar a conexão e os scripts do banco de dados. |

### 📂 Estrutura de diretórios

```text
LogiTech/
├── app/
│   ├── Controllers/
│   │   ├── ChamadoController.php
│   │   └── TecnicoController.php
│   ├── Core/
│   │   └── View.php
│   ├── Models/
│   │   ├── BaseModel.php
│   │   ├── Chamado.php
│   │   └── Tecnico.php
│   └── Views/
│       ├── chamados/
│       │   ├── criar.php
│       │   ├── editar.php
│       │   └── listar.php
│       ├── layouts/
│       │   └── base.php
│       ├── partials/
│       │   └── alertas.php
│       └── erro.php
├── config/
│   ├── Database.php
│   ├── chamado.pgsql
│   ├── initial.pgsql
│   └── tecnicos.pgsql
├── public/
│   ├── css/
│   │   └── style.css
│   ├── index.php
│   └── router.php
├── vendor/
├── .gitignore
├── composer.json
└── README.md
```

---

## 🗄️ Banco de dados

O sistema utiliza o **PostgreSQL** como banco de dados relacional, responsável por armazenar e organizar as informações dos chamados e técnicos.

### Diagrama de entidade e relacionamento

```mermaid
erDiagram
    TECNICOS o|--o{ CHAMADOS : possui

    TECNICOS {
        int id PK
        varchar nome
        varchar especialidade
        boolean ativo
    }

    CHAMADOS {
        int id PK
        varchar titulo
        text descricao
        enum prioridade
        enum status
        timestamp criado_em
        int tecnico_id FK
    }
```

### Tabela `chamados`

Responsável pelo armazenamento das solicitações de suporte técnico.

| Campo | Descrição |
| :--- | :--- |
| `id` | Identificador único do chamado. |
| `titulo` | Título da solicitação. |
| `descricao` | Descrição detalhada do problema. |
| `prioridade` | Nível de prioridade. |
| `status` | Situação atual do chamado. |
| `criado_em` | Data e horário de criação. |
| `tecnico_id` | Identificador do técnico associado. |

### Tabela `tecnicos`

Responsável pelo armazenamento das informações dos técnicos.

| Campo | Descrição |
| :--- | :--- |
| `id` | Identificador único do técnico. |
| `nome` | Nome do técnico. |
| `especialidade` | Área de atuação. |
| `ativo` | Situação de atividade do técnico. |

O relacionamento entre as tabelas é realizado pela chave estrangeira `tecnico_id`, permitindo associar chamados a técnicos no banco de dados.

O relacionamento já existe no banco, mas a atribuição de técnicos ainda não está disponível nos formulários atuais.

---

## ⚙️ Instalação e execução

### 1. Pré-requisitos

Antes de executar o projeto, certifique-se de possuir as seguintes ferramentas instaladas:

- [PHP 8.4 ou superior](https://www.php.net/downloads.php)
- [Composer](https://getcomposer.org/download/)
- [PostgreSQL](https://www.postgresql.org/download/)
- [Git](https://git-scm.com/downloads)
- [Visual Studio Code](https://code.visualstudio.com/)

A extensão `pdo_pgsql` do PHP também deve estar habilitada.

### 2. Clonar o repositório

Abra o terminal e execute:

```bash
git clone https://github.com/Cristantenicollas/LogiTech.git
```

Acesse a pasta do projeto:

```bash
cd LogiTech
```

### 3. Configurar o Composer

Execute o comando:

```bash
composer dump-autoload
```

Esse comando gera os arquivos necessários para o carregamento automático das classes, conforme o padrão PSR-4 configurado no `composer.json`.

### 4. Configurar o banco de dados

Com o PostgreSQL em execução, utilize o banco:

```sql
CREATE DATABASE logitech_db;
```

Confira as configurações de conexão no arquivo:

```text
config/Database.php
```

Configure as informações de acordo com o seu ambiente:

- Host;
- Porta;
- Nome do banco de dados;
- Usuário;
- Senha.

Para um banco vazio, execute o script de instalação inicial:

```bash
psql -h SEU_HOST -U logitech -d logitech_db -f config/initial.pgsql
```

Como alternativa, execute os scripts originais:

```bash
psql -h SEU_HOST -U logitech -d logitech_db -f config/chamado.pgsql
psql -h SEU_HOST -U logitech -d logitech_db -f config/tecnicos.pgsql
```

> [!IMPORTANT]
> Utilize apenas uma das alternativas de importação. Caso o banco de dados já esteja configurado, não é necessário executar novamente os scripts de criação das tabelas.

> [!WARNING]
> Nunca compartilhe senhas ou credenciais reais do banco de dados em repositórios públicos.

### 5. Iniciar o servidor

Na raiz do projeto, execute:

```bash
php -S localhost:8000 -t public public/router.php
```

### 6. Acessar a aplicação

Abra o navegador e acesse:

**http://localhost:8000**

A página inicial redirecionará para a listagem de chamados.

---

## 📡 Rotas da aplicação

O sistema utiliza o parâmetro `url` para identificar o controller, o método e os parâmetros da requisição.

```text
?url=controller/metodo/parametro
```

### Rotas de chamados

| Método | Rota | Descrição |
| :---: | :--- | :--- |
| `GET` | `?url=chamado/index` | Redireciona para a listagem. |
| `GET` | `?url=chamado/listar` | Lista todos os chamados. |
| `GET` | `?url=chamado/listar&status=Aberto` | Filtra chamados abertos. |
| `GET` | `?url=chamado/criar` | Exibe o formulário de cadastro. |
| `POST` | `?url=chamado/salvar` | Registra um chamado. |
| `GET` | `?url=chamado/editar/{id}` | Exibe o formulário de edição. |
| `GET` | `?url=chamado/exibir/{id}` | Redireciona para a edição. |
| `POST` | `?url=chamado/atualizar` | Atualiza um chamado. |
| `POST` | `?url=chamado/excluir` | Exclui um chamado. |
| `GET` | `?url=chamado/listarJson` | Retorna os chamados em JSON. |

### Rotas de técnicos

| Método | Rota | Descrição |
| :---: | :--- | :--- |
| `GET` | `?url=tecnico/index` | Exibe a página básica de técnicos. |
| `GET` | `?url=tecnico/perfil/{id}` | Exibe a página básica de perfil. |
| `GET` | `?url=tecnico/listar` | Retorna os técnicos em JSON. |
| `GET` | `?url=tecnico/listarativo/true` | Consulta técnicos ativos em JSON. |

### Exemplo de requisição

```http
GET http://localhost:8000/?url=chamado/listarJson
```

Exemplo ilustrativo de resposta:

```json
[
    {
        "id": 1,
        "titulo": "Problema de conexão",
        "descricao": "Computador sem acesso à rede interna.",
        "prioridade": "Alta",
        "status": "Aberto",
        "criado_em": "2026-12-08 10:00:00"
    }
]
```

As operações de criação, edição e exclusão utilizam formulários HTML enviados via POST com proteção CSRF.

---

## 🔄 Operações CRUD

O projeto implementa as quatro principais operações de manipulação de dados.

```mermaid
flowchart LR
    A[CRUD] --> B[Create - Cadastrar]
    A --> C[Read - Consultar]
    A --> D[Update - Atualizar]
    A --> E[Delete - Excluir]
```

| Operação | Significado | Aplicação |
| :--- | :--- | :--- |
| **CREATE** | Criar | Cadastro de novos chamados. |
| **READ** | Consultar | Listagem e consulta dos registros. |
| **UPDATE** | Atualizar | Alteração das informações dos chamados. |
| **DELETE** | Excluir | Remoção dos chamados cadastrados. |

---

## 🔐 Segurança

O sistema implementa práticas de segurança no gerenciamento de chamados.

| Recurso | Implementação |
| :--- | :--- |
| **SQL Injection** | Consultas parametrizadas utilizando PDO. |
| **XSS** | Escape de dados dinâmicos nas novas Views com `htmlspecialchars()`. |
| **CSRF** | Tokens de segurança gerados e validados por sessão. |
| **Validação de dados** | Verificação de campos obrigatórios e valores permitidos. |
| **Métodos HTTP** | Operações de alteração realizadas por POST. |
| **Sessões** | Cookies com HttpOnly, SameSite=Lax e modo estrito. |
| **PRG** | Padrão Post-Redirect-Get após operações bem-sucedidas. |

> [!NOTE]
> O projeto possui finalidade educacional e ainda não conta com autenticação de usuários ou controle de permissões. Uma revisão adicional de segurança é necessária antes de sua utilização em produção.

---

## 🧪 Testes da aplicação

Com o servidor e o banco de dados em funcionamento, utilize o seguinte checklist para verificar as funcionalidades:

- [ ] Acessar a página inicial.
- [ ] Visualizar os chamados cadastrados.
- [ ] Cadastrar um novo chamado.
- [ ] Validar campos obrigatórios.
- [ ] Editar as informações de um chamado.
- [ ] Alterar a prioridade.
- [ ] Alterar o status.
- [ ] Filtrar chamados por status.
- [ ] Excluir um chamado.
- [ ] Consultar chamados em JSON.
- [ ] Consultar técnicos em JSON.
- [ ] Consultar técnicos ativos.

As rotas JSON podem ser testadas diretamente pelo navegador ou utilizando ferramentas como o **Thunder Client**.

### Solução de problemas

| Problema | Possível solução |
| :--- | :--- |
| `could not find driver` | Habilite a extensão `pdo_pgsql` no PHP. |
| Autoload não encontrado | Execute `composer dump-autoload`. |
| Erro de conexão | Confira as configurações em `Database.php`. |
| Tabela não encontrada | Verifique os scripts do banco de dados. |
| Token CSRF inválido | Recarregue o formulário e verifique os cookies. |

---

## 📚 Conhecimentos aplicados

Durante o desenvolvimento deste projeto, foram utilizados conhecimentos relacionados a:

- Programação Orientada a Objetos (POO);
- Desenvolvimento back-end com PHP;
- Arquitetura MVC;
- Padrão Front Controller;
- Banco de dados relacional;
- Linguagem SQL;
- Operações CRUD;
- Namespaces;
- Autoload com Composer e PSR-4;
- Conexão com banco de dados utilizando PDO;
- Métodos HTTP;
- Desenvolvimento de interfaces web;
- Validação de formulários;
- Sessões PHP;
- Segurança de aplicações web;
- Controle de versão com Git e GitHub.

---

## 💡 Melhorias futuras

- [ ] Implementar autenticação de usuários.
- [ ] Desenvolver um painel administrativo.
- [ ] Implementar controle de permissões.
- [ ] Desenvolver o CRUD visual de técnicos.
- [ ] Permitir atribuição de técnicos aos chamados.
- [ ] Adicionar pesquisa por título e descrição.
- [ ] Criar um dashboard com indicadores de atendimento.
- [ ] Implementar histórico de alterações.
- [ ] Adicionar testes automatizados.
- [ ] Configurar variáveis de ambiente.

---

## 👨‍💻 Desenvolvedor

<div align="center">

### Nícollas Cristante Gonçalves

Estudante de Tecnologia da Informação e Desenvolvimento de Sistemas.

[![GitHub](https://img.shields.io/badge/GitHub-Cristantenicollas-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/Cristantenicollas)

</div>

---

## 🎓 Finalidade acadêmica

Este projeto foi desenvolvido para fins educacionais, com o objetivo de aplicar conhecimentos de programação, desenvolvimento web, banco de dados e arquitetura de software na construção de um sistema de gerenciamento de chamados.

---

<div align="center">

### 🖥️ LogiTech Sistemas

**Tecnologia, organização e eficiência no suporte de TI.**

![Status](https://img.shields.io/badge/Status-Em%20Desenvolvimento-success?style=for-the-badge)
![Projeto](https://img.shields.io/badge/Projeto-Acadêmico-blue?style=for-the-badge)

⭐ Se gostou do projeto, deixe uma estrela no repositório!

**Desenvolvido por Nícollas Cristante Gonçalves**

[⬆ Voltar ao topo](#-logitech-sistemas)

</div>
