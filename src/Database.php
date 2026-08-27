<?php

declare(strict_types=1);

namespace Yussuf\Core;

class Database
{
    private static ?\PDO $instance = null;
    private static array $config = [
        'driver'   => 'pgsql',
        'host'     => 'localhost',
        'port'     => '5433',
        'dbname'   => 'gestion_note_v2',
        'user'     => 'ichigo',
        'password' => 'password',
    ];

    private function __construct() {}

    public static function configure(array $config): void
    {
        self::$config = array_merge(self::$config, $config);
        self::$instance = null;
    }

    public static function getInstance(): ?\PDO
    {
        if (self::$instance === null) {
            $driver = self::$config['driver'] ?? getenv('DB_DRIVER') ?: 'pgsql';
            $host   = self::$config['host'] ?? getenv('DB_HOST') ?: 'localhost';
            $port   = self::$config['port'] ?? getenv('DB_PORT') ?: '5433';
            $dbname = self::$config['dbname'] ?? getenv('DB_NAME') ?: 'gestion_note_v2';
            $user   = self::$config['user'] ?? getenv('DB_USER') ?: 'ichigo';
            $pass   = self::$config['password'] ?? getenv('DB_PASS') ?: 'password';

            try {
                $dsn = "{$driver}:host={$host};port={$port};dbname={$dbname}";
                $pdo = new \PDO($dsn, $user, $pass ?: null, [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_OBJ,
                ]);
                self::$instance = $pdo;
            } catch (\PDOException $e) {
                return null;
            }
        }

        return self::$instance;
    }

    public static function query(string $sql, bool $single = true): mixed
    {
        return self::executeQuery($sql, [], $single);
    }

    private static function prepare(string $sql, array $datas = []): \PDOStatement
    {
        $pdo = self::getInstance();
        if ($pdo === null) {
            throw new \RuntimeException("Impossible d'établir la connexion à la base de données.");
        }
        $statement = $pdo->prepare($sql);
        $statement->execute($datas);
        return $statement;
    }

    public static function executeQuery(string $sql, array $datas = [], bool $single = true): mixed
    {
        $statement = self::prepare($sql, $datas);
        return $single ? $statement->fetch(\PDO::FETCH_OBJ) : $statement->fetchAll(\PDO::FETCH_OBJ);
    }

    public static function executeUpdate(string $sql, array $datas = []): int|string
    {
        $statement = self::prepare($sql, $datas);
        $pdo = self::getInstance();
        return (str_starts_with(strtoupper(trim($sql)), 'INSERT'))
            ? $pdo->lastInsertId()
            : $statement->rowCount();
    }

    public static function getAllData(string $tableName): array
    {
        $sql = "SELECT * FROM {$tableName}";
        return self::query($sql, false);
    }
}
