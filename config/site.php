<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site identity
    |--------------------------------------------------------------------------
    */

    'name' => env('SITE_NAME', 'GHPU — Grupo de Hotéis e Pousadas de Ubatuba'),

    'description' => env(
        'SITE_DESCRIPTION',
        'Site oficial do GHPU — Grupo de Hotéis e Pousadas de Ubatuba. Canal de atendimento do grupo e acesso dos colaboradores ao sistema.'
    ),

    /*
    |--------------------------------------------------------------------------
    | Brand assets
    |--------------------------------------------------------------------------
    |
    | Paths are relative to the configured disk. In production the default
    | disk can be R2, so the files are served from Cloudflare's CDN.
    |
    */

    'assets_disk' => env('SITE_ASSETS_DISK'),

    'logo' => env('SITE_LOGO_PATH', 'configuracoes/logomarca-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png'),

    'favicon' => env('SITE_FAVICON_PATH', 'configuracoes/favivon-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png'),

    'meta_image' => env('SITE_META_IMAGE_PATH', 'configuracoes/metaimg-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png'),

    /*
    |--------------------------------------------------------------------------
    | Links and contact
    |--------------------------------------------------------------------------
    */

    'system_url' => env('COLLABORATOR_SYSTEM_URL', 'https://sistema.ghpu.com.br'),

    'contact_email' => env('CONTACT_EMAIL', 'diretor@ghpu.com.br'),

];
