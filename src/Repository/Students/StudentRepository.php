<?php

namespace App\Repository\Students;

use App\Interfaces\RepositoryInterface;
use App\Model\Students\Student;
use Override;
use PDO;

class StudentRepository implements RepositoryInterface {
  public function __construct(
    private PDO $pdo
  ) {}
  
  /**
   * Responsável por retornar todos os estudantes
   */
  public function list(): array {
    $query = 'SELECT * FROM students';

    $students = $this->pdo->query($query);
    $students = $students->fetchAll(PDO::FETCH_ASSOC);

    return $students;
  }

  /**
   * Responsável por retornar um estudando pelo id
   */
  public function listById(int $id): array {
    $query    = 'SELECT * FROM students WHERE id = ? LIMIT 1';
    $statment = $this->pdo->prepare($query);
    $statment->execute([$id]);
    $student  = $statment->fetchAll(PDO::FETCH_ASSOC);

    return $student;
  }

  /**
   * Responsável por preparar e inserir os estudantes no banco
   * @var Student[] $student
   */
  public function insert(array $students): array {
    $studentsProcessed = [];

    foreach($students as $student) {
      $insertQuery = "INSERT INTO students (name, age) VALUES (?, ?);";

      $statment = $this->pdo->prepare($insertQuery);
      $statment->bindValue(1, $student->name);
      $statment->bindValue(2, $student->ageFormatedBySQL());
      $insertIsSuccess = $statment->execute();

      $studentsProcessed = [
        'name'    => $student->name,
        'success' => $insertIsSuccess
      ];
    }

    return $studentsProcessed;
  }

  /**
   * Responsável por atualizar um estudante
   * @var Student[] $students
   */
  public function update(array $students): array {
    $studentsProcessed = [];
    $query = 'UPDATE students SET name = ?, age = ? WHERE id = ?';
    $statment = $this->pdo->prepare($query);

    foreach($students as $student) {
      $succes = $statment->execute([
        $student->name,
        $student->ageFormatedBySQL(),
        $student->id
      ]);

      $studentsProcessed[] = [
        'success' => $succes,
        'name'    => $student->name
      ];
    }

    return $studentsProcessed;
  }

  /**
   * Responsável por remover um estudante
   */
  public function delete(int $id): bool {
    $query = 'DELETE FROM students WHERE id = ?';

    $statment = $this->pdo->prepare($query);
    $statment->execute([$id]);

    return $statment->rowCount() > 0;
  }
}