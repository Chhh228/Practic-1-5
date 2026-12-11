<?php
declare(strict_types=1);
class Student {
 public const MIN_COURSE=1, MAX_COURSE=4;
 public static int $totalStudents=0;
 public static string $university='Учебный университет';
 public ?string $email=null; public array $grades=[]; public bool $isActive=true;
 public function __construct(public readonly int $id, public string $lastName, public string $firstName, public int $course) {
  if($course<self::MIN_COURSE || $course>self::MAX_COURSE) throw new InvalidArgumentException('Курс должен быть от 1 до 4');
  self::$totalStudents++;
 }
 public function average():float { return $this->grades ? array_sum($this->grades)/count($this->grades) : 0.0; }
}