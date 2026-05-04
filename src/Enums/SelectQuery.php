<?php

namespace App\Enums;

enum SelectQuery: string {
  case SELECT_STUDENTS = 'SELECT * FROM students;';
}