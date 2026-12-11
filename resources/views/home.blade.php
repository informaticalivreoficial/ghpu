@php
    $logoUrl = asset('storage/configuracoes/logomarca-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png');
    $faviconUrl = asset('storage/configuracoes/favivon-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png');
    $metaImageUrl = asset('storage/configuracoes/metaimg-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png');
    $sistemaUrl = 'https://sistema.ghpu.com.br';
    $siteUrl = url('/');
    $siteName = 'GHPU — Grupo de Hotéis e Pousadas de Ubatuba';
    $siteDescription = 'Site oficial do GHPU — Grupo de Hotéis e Pousadas de Ubatuba. Canal de atendimento do grupo e acesso dos colaboradores ao sistema.';
    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'GHPU — Grupo de Hotéis e Pousadas de Ubatuba',
        'alternateName' => 'GHPU',
        'url' => $siteUrl,
        'logo' => $logoUrl,
        'image' => $metaImageUrl,
        'email' => 'contato@ghpu.com.br',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Ubatuba',
            'addressRegion' => 'SP',
            'addressCountry' => 'BR',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => 'contato@ghpu.com.br',
            'availableLanguage' => 'Portuguese',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $siteName }}</title>
    <meta name="description" content="{{ $siteDescription }}">
    <meta name="robots" content="index, follow">
    <meta name="author" content="GHPU">
    <meta name="theme-color" content="#1d4ed8">
    <link rel="canonical" href="{{ $siteUrl }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="pt_BR">
    <meta property="og:site_name" content="GHPU">
    <meta property="og:title" content="{{ $siteName }}">
    <meta property="og:description" content="{{ $siteDescription }}">
    <meta property="og:url" content="{{ $siteUrl }}">
    <meta property="og:image" content="{{ $metaImageUrl }}">
    <meta property="og:image:width" content="800">
    <meta property="og:image:height" content="418">
    <meta property="og:image:alt" content="Logomarca do GHPU — Grupo de Hotéis e Pousadas de Ubatuba">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $siteName }}">
    <meta name="twitter:description" content="{{ $siteDescription }}">
    <meta name="twitter:image" content="{{ $metaImageUrl }}">

    <script type="application/ld+json">
        {!! json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) !!}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-700">
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/90 backdrop-blur">
        <div class="container-page flex h-20 items-center justify-between gap-6">
            <a href="{{ route('home') }}" aria-label="GHPU — página inicial">
                <img src="{{ $logoUrl }}" alt="GHPU — Grupo de Hotéis e Pousadas de Ubatuba" class="h-12 w-auto">
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#sobre" class="transition hover:text-brand-700">Sobre</a>
                <a href="#contato" class="transition hover:text-brand-700">Contato</a>
            </nav>

            <a href="{{ $sistemaUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center justify-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-4 py-2.5 text-xs font-semibold text-brand-700 transition hover:border-brand-300 hover:bg-brand-100 sm:text-sm">
                Acesso dos colaboradores
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </header>

    <main>
        <!-- Sobre -->
        <section id="sobre" class="relative overflow-hidden bg-gradient-to-b from-brand-50/70 via-white to-white">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>

            <div class="container-page relative grid items-center gap-14 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:py-28">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-600">Sobre</p>
                    <h1 class="mt-4 text-4xl font-extrabold leading-[1.15] tracking-tight text-slate-900 sm:text-5xl">
                        Grupo de Hotéis e Pousadas de Ubatuba
                    </h1>
                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                        O GHPU reúne hotéis e pousadas de Ubatuba em torno de um propósito comum: acolher bem quem visita a cidade e valorizar o turismo local.
                    </p>
                    <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">
                        Este é o canal institucional do grupo. Por aqui você fala com a nossa equipe e os colaboradores acessam o sistema de trabalho.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#contato" class="btn-primary">Entrar em contato</a>
                        <a href="{{ $sistemaUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900">
                            Acesso dos colaboradores
                        </a>
                    </div>
                </div>

                <div class="mx-auto w-full max-w-md rounded-3xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50">
                    <img src="{{ $logoUrl }}" alt="Logomarca GHPU" class="h-20 w-auto">

                    <dl class="mt-8 space-y-5">
                        <div class="border-t border-slate-100 pt-5">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Atuação</dt>
                            <dd class="mt-1.5 text-sm font-medium text-slate-800">Hotéis e pousadas em Ubatuba — SP</dd>
                        </div>
                        <div class="border-t border-slate-100 pt-5">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Atendimento</dt>
                            <dd class="mt-1.5 text-sm font-medium text-slate-800">Segunda a sexta, das 8h às 18h</dd>
                        </div>
                        <div class="border-t border-slate-100 pt-5">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Colaboradores</dt>
                            <dd class="mt-1.5 text-sm font-medium text-slate-800">
                                <a href="{{ $sistemaUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 text-brand-700 transition hover:text-brand-800">
                                    sistema.ghpu.com.br
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                                    </svg>
                                </a>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Contato -->
        <section id="contato" class="border-t border-slate-100 bg-slate-50 py-20 lg:py-28">
            <div class="container-page grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
                <div class="lg:pt-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-600">Contato</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Fale com a nossa equipe</h2>
                    <p class="mt-5 text-lg leading-8 text-slate-600">
                        Preencha o formulário e retornaremos o mais breve possível. Você também pode falar com o grupo pelos canais abaixo.
                    </p>

                    <dl class="mt-9 space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white text-brand-700 shadow-sm">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-sm font-semibold text-slate-900">E-mail</dt>
                                <dd class="mt-1 text-sm text-slate-600">
                                    <a href="mailto:contato@ghpu.com.br" class="transition hover:text-brand-700">contato@ghpu.com.br</a>
                                </dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white text-brand-700 shadow-sm">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-sm font-semibold text-slate-900">Horário</dt>
                                <dd class="mt-1 text-sm text-slate-600">Segunda a sexta, das 8h às 18h</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white text-brand-700 shadow-sm">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                            </span>
                            <div>
                                <dt class="text-sm font-semibold text-slate-900">Resposta</dt>
                                <dd class="mt-1 text-sm text-slate-600">Normalmente em até 1 dia útil</dd>
                            </div>
                        </div>
                    </dl>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <livewire:contact-form />
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-100 bg-white py-8">
        <div class="container-page flex flex-col items-center justify-between gap-5 text-sm text-slate-500 sm:flex-row">
            <a href="{{ route('home') }}" aria-label="GHPU — página inicial">
                <img src="{{ $logoUrl }}" alt="GHPU" class="h-10 w-auto">
            </a>

            <div class="flex flex-col items-center gap-2 text-center sm:flex-row sm:gap-6">
                <a href="{{ $sistemaUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="font-medium text-brand-700 transition hover:text-brand-800">
                    Acesso dos colaboradores
                </a>
                <span>&copy; {{ date('Y') }} GHPU. Todos os direitos reservados.</span>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
