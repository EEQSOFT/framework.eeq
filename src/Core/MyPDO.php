<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\{AppException, Database};

class MyPDO implements Database
{
    protected readonly string $dbName;
    protected readonly string $dbHost;
    protected readonly int $dbPort;
    protected readonly string $dbUser;
    protected readonly string $dbPassword;
    protected readonly string $dbDatabase;
    protected readonly string $dbNames;
    protected ?\PDO $pdo = null;
    protected \PDOStatement|false|null $stmt = null;

    public function __construct(string $name = DEFAULT_DATABASE_NAME)
    {
        $database = require DATABASE_FILE;

        $this->dbName = $name;
        $this->dbHost = $database[$name]['db_host'];
        $this->dbPort = $database[$name]['db_port'];
        $this->dbUser = $database[$name]['db_user'];
        $this->dbPassword = $database[$name]['db_password'];
        $this->dbDatabase = $database[$name]['db_database'];
        $this->dbNames = $database[$name]['db_names'];
    }

    public function connect(): void
    {
        try {
            $this->pdo = new \PDO(
                $this->dbName
                    . ':host=' . $this->dbHost
                    . ';port=' . $this->dbPort
                    . ';charset=' . $this->dbNames
                    . ';dbname=' . $this->dbDatabase,
                $this->dbUser,
                $this->dbPassword,
                [
                    \PDO::ATTR_EMULATE_PREPARES => false,
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC
                ]
            );
        } catch (\PDOException $e) {
            throw new AppException(
                'Could not connect to the database',
                0,
                $e
            );
        }
    }

    public function prepare(string $query): \PDOStatement|false
    {
        $this->stmt = $this->pdo->prepare($query);

        return $this->stmt;
    }

    public function execute(array $array = []): bool
    {
        return $this->stmt->execute($array);
    }

    public function fetchColumn(int $column = 0): mixed
    {
        return $this->stmt->fetchColumn($column);
    }

    public function rowCount(): int
    {
        return $this->stmt->rowCount();
    }

    public function lastInsertId(): int
    {
        return (int) $this->pdo->lastInsertId();
    }

    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollBack(): bool
    {
        return $this->pdo->rollBack();
    }
}
