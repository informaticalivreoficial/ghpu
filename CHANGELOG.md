# Histórico de alterações

Todas as mudanças relevantes deste projeto são documentadas neste arquivo.

O formato segue as recomendações do [Keep a Changelog](https://keepachangelog.com/pt-BR/1.1.0/)
e o projeto utiliza [Versionamento Semântico](https://semver.org/lang/pt-BR/).

## [0.1.3] — 2026-12-11

Organização dos assets de marca no Cloudflare R2.

### Adicionado

- Dependência `league/flysystem-aws-s3-v3` para o disco S3/R2.
- `config/site.php` centralizando:
  - disco dos assets;
  - caminhos da logomarca, favicon e metaimg;
  - URL do sistema dos colaboradores;
  - e-mail de contato.
- Variáveis `SITE_*`, `COLLABORATOR_SYSTEM_URL` e `CONTACT_EMAIL` no `.env.example`.

### Alterado

- A view institucional agora gera as URLs das imagens via
  `Storage::disk(...)->url(...)`, usando o R2 quando configurado.
- `config/filesystems.php` aceita `FILESYSTEM_DISK` e mantém compatibilidade com
  `FILESYSTEM_DRIVER`.
- E-mail exibido na página e no JSON-LD padronizado como
  `diretor@ghpu.com.br`.
- Testes fixam o disco `public` via `phpunit.xml` para não depender do R2.

### Verificação

- Arquivos localizados no R2 em `ghpu/configuracoes/...`.
- URLs públicas respondendo **200** para logomarca, favicon e metaimg.
- Página renderizando as três imagens pelo domínio `pub-*.r2.dev`.

## [0.1.2] — 2026-12-11

Integração do formulário de contato com o envio de e-mail pelo Mailtrap.

### Adicionado

- Mailable `App\Mail\ContactMessageReceived` com assunto dinâmico e `Reply-To`
  preenchido com o e-mail de quem enviou o formulário.
- Template HTML do e-mail em `resources/views/mail/contact-message.blade.php`.
- Envio para o endereço configurado em `CONTACT_RECIPIENT_EMAIL`, com padrão
  `diretor@ghpu.com.br`.
- Configuração do mailer `mailtrap` e exemplo de variáveis no `.env.example`.
- Teste garantindo que o e-mail é enviado ao destinatário correto.

### Alterado

- O formulário agora salva a mensagem e dispara a notificação por e-mail.
- Falhas de envio são registradas no log sem interromper o atendimento; a
  mensagem permanece salva em `contact_messages`.

### Verificação

- Envio de teste realizado com sucesso pelo Mailtrap para
  `diretor@ghpu.com.br`.

## [0.1.1] — 2026-12-11

Ajuste visual e de conteúdo: identidade em tons de azul, uso da logomarca real,
metatags de SEO e layout reduzido a duas seções.

### Adicionado

- Logomarca oficial no cabeçalho, no card de apresentação e no rodapé.
- Favicon e imagem de compartilhamento (metaimg) vindos de
  `storage/app/public/configuracoes`.
- Metatags de SEO: `title`, `description`, `robots`, `canonical`, Open Graph,
  Twitter Card e dados estruturados JSON-LD (`Organization`).
- Link “Acesso dos colaboradores” apontando para
  `https://sistema.ghpu.com.br` no cabeçalho, na seção Sobre e no rodapé.

### Alterado

- Paleta verde substituída por tons de azul, alinhados à logomarca do GHPU.
- Layout enxugado: removidas as seções de hero, recursos e apresentação do
  sistema; permanecem apenas **Sobre** e **Contato**.
- Textos ajustados para apresentar o grupo, não o software.
- Testes da página inicial atualizados para cobrir logo, metaimg e link do
  sistema.

## [0.1.0] — 2026-12-11

Reformulação do projeto: remoção da área administrativa, troca do build do
frontend e criação de uma página institucional única com formulário de
atendimento.

### Adicionado

- Página institucional em `resources/views/home.blade.php`, com seções de
  apresentação, recursos, sobre e contato.
- Componente Livewire `App\Livewire\ContactForm` com validação em português,
  estado de envio, botão de nova mensagem e proteção honeypot contra spam.
- Model `ContactMessage` e migration `contact_messages` para armazenar os
  atendimentos recebidos.
- Tailwind CSS integrado ao Vite, com componentes utilitários reutilizáveis
  (`btn-primary`, `field-input`, `field-label`, `field-error`).
- Testes de feature para a página inicial e para o formulário de contato
  (envio, validação, e-mail inválido e honeypot).
- `CHANGELOG.md`, `README.md` atualizado e `.env.example` simplificado.

### Alterado

- Build do frontend migrado de Laravel Mix/Webpack para Vite.
- Estilo da interface migrado de Bootstrap/AdminLTE para Tailwind CSS.
- Laravel atualizado para rodar com PHP 8.3 no Sail.
- `User` e a migration de usuários simplificados para o padrão do Laravel.
- Seeder de usuários simplificado, usando `ADMIN_NOME`, `ADMIN_EMAIL` e
  `ADMIN_PASS` do `.env`.
- Configuração de testes alterada para SQLite em memória.
- Rota `/` agora exibe o site institucional em vez de redirecionar para o login.

### Removido

- Área administrativa completa, incluindo controllers, requests, views, rotas e
  assets do AdminLTE.
- Módulos de blog, notícias, páginas, categorias, menus, empresas, ocorrências,
  modelos, comentários, mensagens, permissões/perfis, configurações, sitemap,
  analytics e envio de e-mails.
- Models, services, repositories, helpers, mails, notifications e migrations
  relacionados aos módulos removidos.
- Dependências não utilizadas: AdminLTE, Spatie Permission, Spatie Analytics,
  Spatie Sitemap, Maatwebsite Excel, Intervention Image, Goutte, QR Code,
  Laravel UI, Sanctum, entre outras.
- Assets legados em `public/backend`, `public/frontend`, `public/vendor`,
  `public/js`, `public/css` e `public/mix-manifest.json`.
- Vue, Vuex, SweetAlert e demais dependências do frontend antigo.
- Views de autenticação e de erros publicadas, que referenciavam o AdminLTE.

### Banco de dados

- Banco recriado localmente com `php artisan migrate:fresh --seed`.
- Migrations mantidas: `users`, `password_resets` e `contact_messages`.
- Tabelas antigas do admin e dos módulos removidos não são mais criadas.

### Notas de migração

- Em um ambiente existente, execute `php artisan migrate:fresh --seed` para
  aplicar o novo schema limpo. **Esse comando apaga todos os dados.**
- O formulário de atendimento apenas grava as mensagens na tabela
  `contact_messages`; nenhum e-mail é enviado nesta versão.
- O usuário criado pelo seeder usa as variáveis `ADMIN_NOME`, `ADMIN_EMAIL` e
  `ADMIN_PASS` (com valores padrão definidos no `.env.example`).

### Histórico de commits

| Commit | Descrição |
| --- | --- |
| `c6b0c30` | Atualiza runtime para PHP 8.3 e serviços locais |
| `80946c9` | Adiciona Livewire 3 |
| `dd23b6b` | Troca webpack.mix por Vite e configura Tailwind CSS |
| `c3a5b05` | Remove área administrativa e módulos legados |
| `a03ab39` | Cria página institucional com formulário de atendimento |
| `9a8109e` | Adiciona testes da página inicial e do formulário |
