<?php

return [
    'roles' => [
        [
            'id' => 1,
            'name' => 'administrator',
            'display_name' => 'Administrador',
        ],
        [
            'id' => 2,
            'name' => 'team_manager',
            'display_name' => 'Jefe de obra',
        ],
        [
            'id' => 3,
            'name' => 'client',
            'display_name' => 'Cliente',
        ],
    ],

    'users' => [
        [
            'id' => 1,
            'role_id' => 1,
            'name' => 'Administrador',
            'password' => 'Qwe123456*asd',
            'email' => 'administrador@bayseco.es',
            'phone' => '622222222',
        ],
        [
            'id' => 2,
            'role_id' => 1,
            'name' => 'Jorge Ernesto',
            'password' => 'Qwe123456*asd',
            'email' => 'jebauza@bayseco.es',
            'phone' => '622783646',
        ],
    ],

    'path_temp_folder' => '/temp_folder',
    'ftp_directory_app' => '/export/app',
];
