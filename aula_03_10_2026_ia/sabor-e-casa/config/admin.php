<?php

/*
| Administrador inicial criado por "php artisan db:seed".
| Defina no .env — nunca coloque senhas no código.
*/

return [
    'name' => env('ADMIN_NAME', 'Administrador'),
    'email' => env('ADMIN_EMAIL'),
    'password' => env('ADMIN_PASSWORD'),
];
