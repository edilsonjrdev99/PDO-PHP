<?php

namespace App\Interfaces;

interface RepositoryInterface {
  public function list(): array;

  public function listById(int $id): array;

  public function insert(array $students): array;

  public function update(array $students): array;

  public function delete(int $id): bool;
}