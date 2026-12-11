<?php
$pedidos = [
    [
        'text' => 'Cadastrar Pedido',
        'url'  => 'pedidos/create',
    ],
    [
        'text' => 'Meus Pedidos',
        'url'  => 'pedidos/meuspedidos',
        'can'  => 'user'
    ],
    [
        'text' => 'Listar Pedidos',
        'url'  => 'pedidos',
        'can'  => 'admin'
    ]
];

$menu = [
    [
        'text' => '<i class="fas fa-home"></i> Home',
        'url' => '/',
    ],
    [
        # este item de menu será substituido no momento da renderização
        'key' => 'menu_dinamico',
    ],
    [
        'text' => 'Acesso Restrito',
        'url' => 'restrito',
        'can' => 'admin',
    ],
    [
        'text' => 'Lattes',
        'url' => 'lattes/dashboard',
        'can' => 'admin',
    ],
    // Pedidos temporariamente fora do menu (rotas continuam ativas)
    // [
    //     'text'    => 'Pedidos',
    //     'submenu' => $pedidos
    // ],
];

$right_menu = [
    [
        // menu utilizado para views da biblioteca senhaunica-socialite.
        'key' => 'senhaunica-socialite',
    ],
    [
        'key' => 'laravel-tools',
    ],
    [
        'text' => '<i class="fas fa-cog"></i>',
        'title' => 'Configurações',
        'target' => '_blank',
        'url' => config('app.url') . '/settings',
        'align' => 'right',
        'can'   => 'admin'
    ],
];

return [
    # valor default para a tag title, dentro da section title.
    # valor pode ser substituido pela aplicação.
    'title' => config('app.name'),

    # USP_THEME_SKIN deve ser colocado no .env da aplicação
    'skin' => env('USP_THEME_SKIN', 'uspdev'),

    # chave da sessão. Troque em caso de colisão com outra variável de sessão.
    'session_key' => 'laravel-usp-theme',

    # usado na tag base, permite usar caminhos relativos nos menus e demais elementos html
    # na versão 1 era dashboard_url
    'app_url' => config('app.url'),

    # login e logout
    'logout_method' => 'POST',
    'logout_url' => 'logout',
    'login_url' => 'login',

    # menus
    'menu' => $menu,
    'right_menu' => $right_menu,

    # mensagens flash - https://uspdev.github.io/laravel#31-mensagens-flash
    'mensagensFlash' => false,

    # container ou container-fluid
    'container' => 'container-fluid',

];
