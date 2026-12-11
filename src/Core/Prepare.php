<?php

declare(strict_types=1);

namespace App\Core;

use App\Core\Database;

class Prepare
{
    public array $params = [];
    public \PDOStatement|false|null $stmt = null;

    public function __construct(
        protected readonly Database $database,
        protected readonly string $query
    ) {}

    public function setParameter(string $search, mixed $replace): self
    {
        $this->params[$search] = $replace;

        return $this;
    }

    public function getResult(): \PDOStatement|false
    {
        $this->stmt = $this->database->prepare($this->query);

        return $this->stmt;
    }
}
