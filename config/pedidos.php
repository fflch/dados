<?php

return [
    // Enquanto a funcionalidade estiver em implementação, o cadastro de pedidos
    // fica bloqueado. Defina PEDIDOS_HABILITADO=true no .env para liberar.
    'habilitado' => env('PEDIDOS_HABILITADO', false),
];
