<?php

namespace App\PDO;

use PDO;

// ENUM
use App\Enums\CreateQuery;

class PDOTable {
  public function __construct(
    private PDO $pdo
  ) {}

  /**
   * Responsável por criar as tabelas do banco
   */
  public function createTables(): bool {
    foreach(CreateQuery::cases() as $query) {
      $this->pdo->query($query->value);
    }

    return true;
  }
}