# LogiTech Sistemas — Sistema de Chamados (MVC em PHP)

CRUD de chamados de TI em PHP 8 puro, PostgreSQL (PDO) e arquitetura MVC com Front Controller.

## Arquitetura
- `public/index.php` — Front Controller (roteia `?url=controller/metodo/parametro`)
- `app/Controllers` — recebem a requisição, validam e chamam o Model
- `app/Models` — acesso ao banco (somente Prepared Statements)
- `app/Core/View.php` — motor de templates (layout base, partials, `escapar()` e CSRF)
- `app/Views` — `layouts/base.php`, `partials/alertas.php`, `chamados/{listar,criar,editar}.php`

## Segurança
- **SQL Injection:** Prepared Statements no PDO (`EMULATE_PREPARES = false`)
- **XSS:** toda saída passa por `View::escapar()`
- **CSRF:** `View::csrfField()` em todos os formulários POST; o Controller valida com `hash_equals()` e responde **403**
- **PRG:** criar, atualizar e excluir terminam em redirect 303 para a listagem

## Instalação
1. Requisitos: PHP >= 8.4 (extensão `pdo_pgsql`), Composer, PostgreSQL.
2. `composer dump-autoload`
3. Se o banco estiver vazio, execute `psql -h <host> -U logitech -d logitech_db -f config/initial.pgsql` (inclui chamados e técnicos). Alternativamente, execute os scripts originais `config/chamado.pgsql` e `config/tecnicos.pgsql`, nessa ordem. Não execute as duas alternativas. Se as tabelas já estiverem criadas, continue usando o banco existente, sem importar novamente os scripts.
4. Confira as configurações originais em `config/Database.php`; ajuste apenas se o seu ambiente for diferente.
5. Suba o servidor: `php -S localhost:8000 -t public public/router.php`
6. Acesse `http://localhost:8000/`

## Rotas
| Rota | Método | Ação |
|---|---|---|
| `?url=chamado/listar[&status=Aberto]` | GET | Lista (com filtro por status) |
| `?url=chamado/criar` | GET | Formulário de novo chamado |
| `?url=chamado/salvar` | POST | Cria chamado |
| `?url=chamado/editar/{id}` | GET | Formulário de edição |
| `?url=chamado/atualizar` | POST | Atualiza chamado |
| `?url=chamado/excluir` | POST | Exclui chamado |
| `?url=chamado/index` | GET | Redireciona para a listagem |
| `?url=chamado/exibir/{id}` | GET | Redireciona para a edição |
| `?url=chamado/listarJson` | GET | Listagem original de chamados em JSON |
| `?url=tecnico/index` | GET | Página original de técnicos |
| `?url=tecnico/perfil/{id}` | GET | Perfil original de técnico |
| `?url=tecnico/listar` | GET | Lista original de técnicos em JSON |
| `?url=tecnico/listarativo/{ativo}` | GET | Lista original de técnicos ativos |

## Integração AT04
O projeto original mantém o `BaseModel`, o model e o controller de técnicos, os scripts SQL originais, o Composer e a configuração de conexão. O CRUD de chamados foi integrado ao model existente, incluindo o filtro por status e o método de exclusão. As rotas de chamados passam a exibir as telas MVC; a listagem JSON antiga continua disponível em `chamado/listarJson`.
