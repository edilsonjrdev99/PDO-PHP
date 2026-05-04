<?php

// PDO
use App\PDO\PDOTable;

// MODEL
use App\Model\Students\Student;

// REPOSITORY
use App\Repository\Students\StudentRepository;

require_once __DIR__ . '/vendor/autoload.php';

$databasePath = __DIR__ . '/banco.sqlite';

$pdo = new PDO(
  "sqlite:$databasePath",
  null,
  null,
  []
);

$pdoTable = new PDOTable($pdo);
$pdoTable->createTables();

$student = new Student(
  null,
  "João da', 26); INSERT INTO students (name, age) VALUES ('teste', 24); -- silva",
  new DateTimeImmutable('2000-01-01')
);

$students = [
  new Student(
    1, 
    'teste', 
    new DateTimeImmutable('2000-02-02')
  ),
  new Student(
    2, 
    'teste 2', 
    new DateTimeImmutable('2000-02-02')
  )
];

$studentRepository = new StudentRepository($pdo);
$listStudentById   = $studentRepository->listById(1);
$insertStudent     = $studentRepository->insert([$student]);
$removeStudent     = $studentRepository->delete(5);
$updateStudent     = $studentRepository->update($students);
$allStudents       = $studentRepository->list();

var_dump($allStudents);