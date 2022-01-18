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
    ],

    'users' => [
        [
            'id' => 1,
            'role_id' => 1,
            'name' => 'Administrador',
            'password' => 'Qwe123456*asd',
            'email' => 'administrador@bayseco.es',
        ],
    ],
];
