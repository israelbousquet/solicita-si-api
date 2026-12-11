# Solicita SI - API

API REST para gestão de solicitações acadêmicas do Solicita SI, portal utilizado pelos alunos do curso de Sistemas de Informação da UFF para registrar pedidos à Secretaria e a outros setores do curso.

O projeto é desenvolvido como Trabalho de Conclusão de Curso, a partir da especificação fornecida pelo responsável pelo sistema, e tem como objetivo servir de base para a evolução do sistema, incluindo um futuro aplicativo mobile. Atualmente em desenvolvimento.

## Tecnologias

- PHP 8.3+
- Laravel 13
- MySQL 8.4
- Laravel Sail (Docker)

## Pré-requisitos

- Docker
- No Windows, terminal do WSL2

Como alternativa, o projeto pode ser executado no GitHub Codespaces (Code > Codespaces), sem instalação local.

## Instalação

```bash
# 1. Clonar o repositório e criar o arquivo de ambiente
git clone https://github.com/israelbousquet/solicita-si-api.git
cd solicita-si-api
cp .env.example .env

# 2. Instalar as dependências
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/var/www/html" -w /var/www/html \
    laravelsail/php83-composer:latest composer install --ignore-platform-reqs --no-scripts
```

O passo 2 apenas baixa as dependências. Os scripts do Composer são executados no passo 3, já com a versão de PHP do projeto.

### Atalho para o Sail

Para evitar digitar `./vendor/bin/sail` a cada comando, configure o alias no terminal:

```bash
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
```

Sem o alias, substitua `sail` por `./vendor/bin/sail` nos comandos seguintes.

### Subir a aplicação

```bash
# 3. Subir os containers e preparar o banco de dados
sail up -d
sail composer install
sail artisan key:generate
sail artisan migrate --seed
```

Para verificar a instalação e o funcionamento da base, acesse http://localhost/api/tipo-pedidos. A resposta deve listar os tipos de solicitação cadastrados.

## Comandos úteis

| Comando | Descrição |
| --- | --- |
| `sail up -d` | Inicia os containers |
| `sail down` | Para os containers |
| `sail artisan migrate:fresh --seed` | Recria o banco com os dados iniciais, recria as seeds |
| `sail artisan test` | Executa os testes |
| `sail bin pint` | Formata o código no padrão do Laravel |
| `sail bin pint --test` | Verifica se o código está no padrão, sem alterar os arquivos |

## Solução de problemas

| Problema | Solução |
| --- | --- |
| Porta 3306 em uso | Defina `FORWARD_DB_PORT=3307` no `.env` |
| Porta 80 em uso | Defina `APP_PORT=8080` no `.env` e acesse http://localhost:8080 |
| Banco sem usuário ou sem tabelas após alterar o `.env` | Execute `sail down -v` para recriar o volume do banco e repita o passo 3 |