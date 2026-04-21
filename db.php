<?php
// db.php — include this in every script that needs DB access

function getConnection(): PDO {
    static $pdo = null; // cached — only one connection created

    if ($pdo === null) {
        $config = [
            'host'    => '127.0.0.1',
            'dbname'  => 'webdb',
            'user'    => 'root',
            'pass'    => '',
            'charset' => 'utf8mb4',
        ];

        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";

        $pdo = new PDO($dsn, $config['user'], $config['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    return $pdo;
}