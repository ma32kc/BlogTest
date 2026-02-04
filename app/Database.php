<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Thin wrapper around PDO creation.
 */
final class Database
{
    /**
     * @var PDO
     */
    private PDO $pdo;

    /**
     * @param array{
     *   host: string,
     *   port: int,
     *   name: string,
     *   user: string,
     *   pass: string,
     *   charset: string
     * } $config
     */
    public function __construct(array $config)
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4',
        ];

        $this->pdo = new PDO($dsn, $config['user'], $config['pass'], $options);
    }

    /**
     * @return PDO
     */
    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
