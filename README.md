# CRUD de Estações Meteorológicas com Laravel

Este é um projeto de demonstração que implementa um CRUD (Create, Read, Update, Delete) completo para gerenciar um cadastro de estações meteorológicas. A aplicação foi desenvolvida utilizando o framework PHP Laravel e o banco de dados PostgreSQL.

## Funcionalidades

- **Criar:** Adicionar novas estações meteorológicas com nome, latitude e longitude.
- **Listar:** Visualizar todas as estações cadastradas em uma tabela paginada.
- **Editar:** Atualizar as informações de uma estação existente.
- **Deletar:** Remover uma estação do cadastro.

## Tecnologias Utilizadas

- **Back-end:**
  - [PHP 8.1+](https://www.php.net/)
  - [Laravel 10.x](https://laravel.com/)
- **Banco de Dados:**
  - [PostgreSQL](https://www.postgresql.org/)
- **Front-end:**
  - Templates [Blade](https://laravel.com/docs/blade)
  - [Bootstrap 5](https://getbootstrap.com/) para estilização
- **Ambiente de Desenvolvimento:**
  - [Composer](https://getcomposer.org/) para gerenciamento de dependências PHP.
  - [Git](https://git-scm.com/) para versionamento de código.

## Pré-requisitos

Antes de começar, garanta que você tenha os seguintes softwares instalados na sua máquina:
- PHP (versão 8.1 ou superior)
- Composer
- PostgreSQL
- Git

## Instalação e Execução

Siga os passos abaixo para configurar e executar o projeto em seu ambiente local.

**1. Clone o repositório:**
```bash
git clone [https://github.com/SEU-USUARIO/laravel-estacoes-crud.git](https://github.com/SEU-USUARIO/laravel-estacoes-crud.git)
cd laravel-estacoes-crud
```
*(Lembre-se de substituir `SEU-USUARIO` pelo seu nome de usuário no GitHub)*

**2. Instale as dependências:**
Use o Composer para instalar todas as dependências do PHP definidas no `composer.json`.
```bash
composer install
```

**3. Configure o arquivo de ambiente:**
Copie o arquivo de exemplo `.env.example` para um novo arquivo chamado `.env`.
```bash
cp .env.example .env
```

**4. Gere a chave da aplicação:**
Este comando irá gerar uma chave única para a sua aplicação no arquivo `.env`.
```bash
php artisan key:generate
```

**5. Configure o Banco de Dados no arquivo `.env`:**
Abra o arquivo `.env` e edite as variáveis de banco de dados para se conectarem ao seu PostgreSQL. Você precisará criar um banco de dados vazio (ex: `db_estacoes`) previamente.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=db_estacoes
DB_USERNAME=postgres
DB_PASSWORD=sua_senha_aqui
```

**6. Execute as Migrations:**
Este comando irá criar todas as tabelas necessárias no seu banco de dados.
```bash
php artisan migrate
```

**7. Inicie o servidor local:**
O Artisan serve iniciará a aplicação, que estará disponível em `http://127.0.0.1:8000`.
```bash
php artisan serve
```

**8. Acesse a aplicação:**
Abra seu navegador e acesse a URL: **[http://127.0.0.1:8000/estacoes](http://127.0.0.1:8000/estacoes)**

## Estrutura do Banco de Dados

A aplicação utiliza uma tabela principal chamada `estacoes`, com a seguinte estrutura:

| Coluna      | Tipo              | Descrição                                |
|-------------|-------------------|------------------------------------------|
| `id`        | `BIGINT` (PK)     | Identificador único da estação.          |
| `nome`      | `VARCHAR(255)`    | Nome da estação.                         |
| `latitude`  | `DECIMAL(10, 7)`  | Coordenada de latitude.                  |
| `longitude` | `DECIMAL(10, 7)`  | Coordenada de longitude.                 |
| `created_at`| `TIMESTAMP`       | Data e hora de criação do registro.      |
| `updated_at`| `TIMESTAMP`       | Data e hora da última atualização.       |