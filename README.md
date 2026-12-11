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

## Identidade visual e SEO

- Logomarca, favicon e metaimg ficam em `storage/app/public/configuracoes`.
- O acesso público depende do link simbólico criado por `php artisan storage:link`.
- As metatags de SEO e os dados estruturados estão em `resources/views/home.blade.php`.
- O botão “Acesso dos colaboradores” direciona para `https://sistema.ghpu.com.br`.

## Testes

```bash
./vendor/bin/sail artisan test
```

Os testes usam SQLite em memória.

## Histórico de alterações

Consulte o [CHANGELOG.md](CHANGELOG.md).

## Licença

[MIT](https://choosealicense.com/licenses/mit/)
