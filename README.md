# GHPU

Site institucional do GHPU, com uma página única e um formulário de atendimento.
O projeto está em reformulação: a área administrativa foi removida por enquanto e
o banco mantém apenas o necessário para usuários e mensagens de contato.

## Stack

- [Laravel 10](https://laravel.com/)
- [Livewire 3](https://livewire.laravel.com/)
- [Tailwind CSS 3](https://tailwindcss.com/)
- [Vite](https://vitejs.dev/)
- MySQL/MariaDB
- [Laravel Sail](https://laravel.com/docs/sail) para o ambiente local

## Requisitos

- PHP 8.3
- Composer
- Node.js 18+
- Docker (para o Sail)

## Instalação

```bash
cp .env.example .env
composer install
npm install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
npm run dev
```

A aplicação estará disponível em `http://localhost`.

Para gerar os assets de produção:

```bash
npm run build
```

## Estrutura principal

- `routes/web.php` — rota única do site (`/`).
- `resources/views/home.blade.php` — página institucional.
- `app/Livewire/ContactForm.php` — componente do formulário de atendimento.
- `resources/views/livewire/contact-form.blade.php` — interface do formulário.
- `app/Models/ContactMessage.php` — model das mensagens recebidas.
- `database/migrations/*_create_contact_messages_table.php` — tabela de atendimentos.

As mensagens enviadas pelo formulário ficam armazenadas na tabela
`contact_messages` e também são enviadas por e-mail para o endereço definido em
`CONTACT_RECIPIENT_EMAIL` (padrão: `diretor@ghpu.com.br`).

## E-mail

O envio usa o mailer `mailtrap` configurado em `config/mail.php`, apontando para
o SMTP de envio do Mailtrap. Configure no `.env`:

```env
MAIL_MAILER=mailtrap
MAIL_FROM_ADDRESS=suporte@informaticalivre.com.br
MAILTRAP_HOST=live.smtp.mailtrap.io
MAILTRAP_PORT=587
MAILTRAP_USERNAME=api
MAILTRAP_API_KEY=sua_api_key
CONTACT_RECIPIENT_EMAIL=diretor@ghpu.com.br
```

O domínio de `MAIL_FROM_ADDRESS` precisa estar verificado no Mailtrap. Se o envio
falhar, a mensagem continua salva em `contact_messages` e o erro é registrado no
log.

## Assets no Cloudflare R2

A logomarca, o favicon e a metaimg ficam no bucket público do R2, dentro da
subpasta definida em `R2_ROOT` (por exemplo `ghpu/configuracoes/...`).

- O disco `r2` está em `config/filesystems.php` e usa
  `league/flysystem-aws-s3-v3`.
- `config/site.php` centraliza os caminhos dos assets, o disco utilizado, o link
  do sistema e o e-mail de contato.
- A view resolve as URLs com `Storage::disk(...)->url(...)`, então as imagens são
  servidas pelo domínio público do R2 (`R2_URL`).

Variáveis principais:

```env
FILESYSTEM_DISK=r2
SITE_ASSETS_DISK=r2

R2_ACCOUNT_ID=
R2_ACCESS_KEY_ID=
R2_SECRET_ACCESS_KEY=
R2_BUCKET=
R2_URL=https://pub-xxxxxxxx.r2.dev
R2_ROOT=ghpu
R2_REGION=auto
R2_ENDPOINT=
R2_USE_PATH_STYLE_ENDPOINT=false

SITE_LOGO_PATH=configuracoes/logomarca-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png
SITE_FAVICON_PATH=configuracoes/favivon-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png
SITE_META_IMAGE_PATH=configuracoes/metaimg-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png
COLLABORATOR_SYSTEM_URL=https://sistema.ghpu.com.br
CONTACT_EMAIL=diretor@ghpu.com.br
```

Para desenvolvimento local sem R2, use `FILESYSTEM_DISK=public` e mantenha os
arquivos em `storage/app/public/configuracoes` com `php artisan storage:link`.

## SEO

As metatags, Open Graph, Twitter Card e dados estruturados JSON-LD estão em
`resources/views/home.blade.php`.

## Testes

```bash
./vendor/bin/sail artisan test
```

Os testes usam SQLite em memória.

## Histórico de alterações

Consulte o [CHANGELOG.md](CHANGELOG.md).

## Licença

[MIT](https://choosealicense.com/licenses/mit/)
