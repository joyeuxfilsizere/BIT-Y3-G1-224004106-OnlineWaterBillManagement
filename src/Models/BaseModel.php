<?php

declare(strict_types=1);

namespace App\Models;

use PDO;

/**
 * Shared PDO dependency for persistence classes.
 */
abstract class BaseModel
{
    protected PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
}
