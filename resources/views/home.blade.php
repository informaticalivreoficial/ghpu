<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GHPU — Gestão simples para hotéis e pousadas</title>
    <meta name="description" content="A GHPU organiza colaboradores, ocorrências e atendimentos da sua operação hoteleira em um só lugar.">

    <meta property="og:title" content="GHPU — Gestão simples para hotéis e pousadas">
    <meta property="og:description" content="Centralize pessoas, ocorrências e atendimento em uma plataforma simples e objetiva.">
    <meta property="og:type" content="website">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-white font-sans text-slate-700">
    <header class="sticky top-0 z-50 border-b border-slate-100 bg-white/80 backdrop-blur">
        <div class="container-page flex h-16 items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="GHPU — página inicial">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-sm font-extrabold text-white">G</span>
                <span class="text-lg font-bold tracking-tight text-slate-900">GHPU</span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium text-slate-600 md:flex">
                <a href="#recursos" class="transition hover:text-brand-700">Recursos</a>
                <a href="#sobre" class="transition hover:text-brand-700">Sobre</a>
                <a href="#contato" class="transition hover:text-brand-700">Contato</a>
            </nav>

            <a href="#contato" class="btn-primary !px-5 !py-2.5">Fale conosco</a>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section class="relative overflow-hidden bg-gradient-to-b from-brand-50/80 via-white to-white">
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-200/40 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -left-24 bottom-0 h-72 w-72 rounded-full bg-emerald-100/60 blur-3xl" aria-hidden="true"></div>

            <div class="container-page relative grid items-center gap-14 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:py-28">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-brand-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-brand-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                        Gestão para hotéis e pousadas
                    </span>

                    <h1 class="mt-6 text-4xl font-extrabold leading-[1.1] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                        Menos planilhas.<br>
                        <span class="text-brand-600">Mais controle</span> da operação.
                    </h1>

                    <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600">
                        A GHPU reúne colaboradores, ocorrências e atendimentos em um só lugar, com uma interface simples para a rotina do seu hotel ou pousada.
                    </p>

                    <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                        <a href="#contato" class="btn-primary">Solicitar atendimento</a>
                        <a href="#recursos" class="inline-flex items-center justify-center rounded-full border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900">
                            Conhecer os recursos
                        </a>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-slate-500">
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Simples de usar
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Acesso pela web
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <svg class="h-5 w-5 text-brand-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            Sem instalação
                        </span>
                    </div>
                </div>

                <!-- Painel ilustrativo -->
                <div class="relative mx-auto w-full max-w-md lg:max-w-none">
                    <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-tr from-brand-100/70 to-emerald-50 blur-xl" aria-hidden="true"></div>

                    <div class="relative rounded-3xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                            <div>
                                <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Visão geral</p>
                                <p class="mt-1 text-base font-semibold text-slate-900">Operação de hoje</p>
                            </div>
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700">Online</span>
                        </div>

                        <div class="mt-5 space-y-3">
                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Colaboradores</p>
                                        <p class="text-xs text-slate-500">Equipe organizada</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-900">12</span>
                            </div>

                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Ocorrências</p>
                                        <p class="text-xs text-slate-500">2 aguardando análise</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700">2</span>
                            </div>

                            <div class="flex items-center justify-between rounded-2xl bg-slate-50 px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white text-brand-600 shadow-sm">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Atendimentos</p>
                                        <p class="text-xs text-slate-500">Canal centralizado</p>
                                    </div>
                                </div>
                                <span class="text-sm font-bold text-slate-900">5</span>
                            </div>
                        </div>

                        <div class="mt-5 rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-3">
                            <p class="text-xs font-medium text-brand-800">Tudo em um só painel, sem complicação.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Recursos -->
        <section id="recursos" class="border-t border-slate-100 bg-white py-20 lg:py-28">
            <div class="container-page">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-600">Recursos</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">O essencial para a sua operação</h2>
                    <p class="mt-4 text-lg leading-8 text-slate-600">
                        Sem excesso de ferramentas. Apenas o que a sua equipe precisa para manter a rotina organizada.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 md:grid-cols-3">
                    <article class="rounded-3xl border border-slate-200 bg-white p-7 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg hover:shadow-slate-200/60">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                            </svg>
                        </span>
                        <h3 class="mt-6 text-lg font-bold text-slate-900">Colaboradores</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Cadastre e mantenha as informações da equipe organizadas, com acesso rápido ao que importa.
                        </p>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-7 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg hover:shadow-slate-200/60">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                            </svg>
                        </span>
                        <h3 class="mt-6 text-lg font-bold text-slate-900">Ocorrências</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Registre situações do dia a dia e acompanhe cada caso até a sua resolução.
                        </p>
                    </article>

                    <article class="rounded-3xl border border-slate-200 bg-white p-7 transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-lg hover:shadow-slate-200/60">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z" />
                            </svg>
                        </span>
                        <h3 class="mt-6 text-lg font-bold text-slate-900">Atendimento</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-600">
                            Centralize solicitações e conversas para não perder nenhum pedido importante.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Sobre -->
        <section id="sobre" class="bg-slate-50 py-20 lg:py-28">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-600">Sobre a GHPU</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Tecnologia que acompanha a rotina</h2>
                    <p class="mt-5 text-lg leading-8 text-slate-600">
                        A GHPU nasceu para simplificar a gestão de hotéis e pousadas. Em vez de várias ferramentas e planilhas espalhadas, sua equipe trabalha com uma visão clara e objetiva.
                    </p>
                    <p class="mt-4 text-base leading-7 text-slate-600">
                        O sistema é acessado direto pelo navegador, sem instalações, e foi pensado para ser direto: cada pessoa encontra rápido o que precisa para fazer o seu trabalho.
                    </p>
                </div>

                <ul class="space-y-4">
                    <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900">Interface objetiva</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">Sem menus confusos ou telas desnecessárias.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900">Acesso pela web</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">Funciona no computador e no celular, sem instalar nada.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4 rounded-2xl border border-slate-200 bg-white p-5">
                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-100 text-brand-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900">Atendimento próximo</p>
                            <p class="mt-1 text-sm leading-6 text-slate-600">Fale com a gente sempre que precisar de suporte.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- Contato -->
        <section id="contato" class="bg-white py-20 lg:py-28">
            <div class="container-page grid gap-12 lg:grid-cols-[0.9fr_1.1fr] lg:gap-16">
                <div class="lg:pt-4">
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-brand-600">Atendimento</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Fale com a nossa equipe</h2>
                    <p class="mt-5 text-lg leading-8 text-slate-600">
                        Preencha o formulário e retornaremos o mais breve possível. Também estamos disponíveis pelos canais abaixo.
                    </p>

                    <dl class="mt-9 space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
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
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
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
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-700">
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

                <div class="rounded-3xl border border-slate-200 bg-slate-50/70 p-6 shadow-sm sm:p-8">
                    <livewire:contact-form />
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-slate-100 bg-white py-8">
        <div class="container-page flex flex-col items-center justify-between gap-4 text-sm text-slate-500 sm:flex-row">
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-600 text-xs font-extrabold text-white">G</span>
                <span class="font-semibold text-slate-700">GHPU</span>
            </div>
            <p>&copy; {{ date('Y') }} GHPU. Todos os direitos reservados.</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
