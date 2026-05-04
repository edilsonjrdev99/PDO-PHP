<?php

namespace App\Model\Students;

use DateTimeImmutable;

class Student {
  public function __construct(
    readonly public ?int $id,
    readonly public string $name,
    readonly public DateTimeImmutable $birthdate
  ) {}

  /**
   * Responsável por retornar a idade do estudante
   */
  public function age(): int {
    $today = new DateTimeImmutable();

    return $this->birthdate->diff($today)->y;
  }

  /**
   * Responsável por formatar a idade do cliente para o padrão do banco
   */
  public function ageFormatedBySQL(): string {
    return $this->birthdate->format('Y-m-d');
  }
}