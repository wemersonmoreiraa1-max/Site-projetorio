# Esqueleto Laravel para autenticação e RBAC

Este diretório contém snippets e arquivos de exemplo para transformar o exemplo PHP anterior em um projeto Laravel funcional com RBAC (CLIENTE, FUNCIONARIO, ADMIN).

Recomendações rápidas
- PHP 8.1+ e Composer
- Laravel 10
- Use Sanctum para autenticação de API (`composer require laravel/sanctum`)

Passos mínimos para criar o projeto:

```bash
composer create-project laravel/laravel laravel-app "^10.0"
cd laravel-app
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
php artisan serve
```

Arquivos de exemplo aqui (copie/integre ao seu projeto Laravel):
- `database/migrations/2026_01_01_000000_create_users_table.php` — migration de exemplo
- `app/Models/User.php` — model Eloquent com `role`
- `app/Http/Controllers/AuthController.php` — register/login/logout usando Sanctum tokens
- `app/Http/Middleware/RoleMiddleware.php` — middleware para proteger rotas por role
- `routes/api.php` — rotas de exemplo (API)

Fluxo de autenticação proposto
- Registro: criar `User` com role `CLIENTE`, enviar verificação por e-mail (opcional)
- Login: gerar token pessoal com Sanctum e retornar token
- Middleware valida token e `role` antes de permitir acesso

Observação
- Esses arquivos são esboços; após copiar ao seu projeto, atualize namespaces e execute `php artisan migrate`.

## Deploy no Render

1. Crie um repositório Git com o conteúdo do projeto (copie a pasta do Laravel para o root do repo ou subpasta).
2. Conecte seu repositório no Render (Create a new Web Service → Connect repo).
3. Escolha branch e selecione `Docker` (ou permita que o Render use `render.yaml`).
4. Defina as variáveis de ambiente no painel do Render (mínimo):
	- `APP_KEY` (se não, o build tentará gerar)
	- `APP_ENV=production`
	- `APP_DEBUG=false`
	- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
	- `PORT=80`
5. O `render.yaml` deste repositório foi ajustado para usar `Dockerfile.prod` (php-fpm + nginx). O `buildCommand` instalará dependências e o `startCommand` iniciará `php-fpm` e `nginx`.
6. Recomendações pós-deploy:
	- Execute `php artisan migrate --force` via Console do Render (ou inclua um job seguro de migração).
	- Configure backups do banco e verifique os valores de `APP_KEY` e secrets no painel do Render.
	- Habilite HTTPS (Render fornece automaticamente certificados para serviços públicos).

7. Clique em Deploy — o Render executará o `buildCommand` do `render.yaml` e iniciará o serviço.

Observações:
- O `Dockerfile.prod` é mais apropriado para produção do que o `Dockerfile` inicial que usava `php artisan serve`.
- Para ambientes empresariais, considere separar `nginx` e `php-fpm` em serviços distintos ou usar um image base robusta com logs e monitoramento.
- Ajuste `render.yaml` plano/recursos conforme necessidade.

Middleware `role`
-----------------
Este esqueleto inclui `app/Http/Middleware/RoleMiddleware.php`. Para usar `->middleware('role:CLIENTE')` nas rotas, registre o middleware no arquivo `app/Http/Kernel.php` do seu projeto Laravel adicionando a entrada abaixo em `$routeMiddleware`:

```php
'role' => \App\Http\Middleware\RoleMiddleware::class,
```

Depois disso, as rotas web do esqueleto (`routes/web.php`) vão respeitar as roles `CLIENTE`, `FUNCIONARIO` e `ADMIN`.


