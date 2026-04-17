<?php
/**
 * Database Connection Configuration
 */

return [
    'host'     => getenv('DB_HOST') ?: 'db',
    'port'     => getenv('DB_PORT') ?: 3306,
    'dbname'   => getenv('DB_NAME') ?: 'nomad_cities',
    'username' => getenv('DB_USER') ?: 'nomad_user',
    'password' => getenv('DB_PASSWORD') ?: 'nomad_pass',
    'charset'  => 'utf8mb4',
];
