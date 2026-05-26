# Admin Dashboards

Projeto Laravel para gerenciamento de dashboards e exposição de dados via API.

## Requisitos

- PHP 8.2+
- Composer
- Node.js 20+ e npm
- MySQL 8+ (ou MariaDB compatível)

## Passo a passo para rodar o projeto

1. Clone o repositório e entre na pasta do projeto.

```bash
git clone <url-do-repositorio>
cd admin-dashboards
```

2. Instale as dependências do PHP.

```bash
composer install
```

3. Instale as dependências do frontend.

```bash
npm install
```

4. Crie o arquivo de ambiente.

```bash
cp .env.example .env
```

5. Configure o banco no arquivo .env.

```env
APP_NAME="Admin Dashboards"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=admin_dashboards
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

6. Gere a chave da aplicação.

```bash
php artisan key:generate
```

7. Rode as migrations e seeders.

```bash
php artisan migrate --seed
```

8. Inicie o servidor backend.

```bash
php artisan serve
```

9. Em outro terminal, inicie o Vite.

```bash
npm run dev
```

10. Acesse no navegador:

- Painel web: http://127.0.0.1:8000
- API de dashboards: http://127.0.0.1:8000/api/dashboards

## Comandos úteis

```bash
# Limpar caches
php artisan optimize:clear

# Rodar testes
php artisan test
```

## Problemas comuns

1. Erro de conexão com banco:
Verifique DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME e DB_PASSWORD no arquivo .env.

2. Erro 500 após alterar .env:
Execute php artisan optimize:clear.

3. Frontend sem estilos:
Confirme que npm run dev está em execução.
