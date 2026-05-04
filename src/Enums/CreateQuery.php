<?php

namespace App\Enums;

enum CreateQuery: string {
  case CREATE_STUDENTS = '
    CREATE TABLE IF NOT EXISTS students (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      age INTEGER NOT NULL
    );
  ';
}