<?php

return [
    'db' => [
        'driver' => 'mysql',
        'dbname' => getenv('DB_NAME'),
        'host'    => getenv('DB_HOST'),
        'charset' => 'utf8mb4',
        'port' => 3366,
    ],
    'user' => getenv('DB_USERNAME'),
    'password' => getenv('DB_PASSWORD'),
    'options' => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]
];  

