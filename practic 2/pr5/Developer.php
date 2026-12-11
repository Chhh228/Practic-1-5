<?php
declare(strict_types=1);
require_once __DIR__.'/Employee.php';
class Developer extends Employee {
 public function __construct(string $name,float $salary,string $passport,private string $level){parent::__construct($name,$salary,$passport);if(!in_array($level,['junior','middle','senior'],true))throw new InvalidArgumentException('Неизвестный уровень');}
 public function getSalary():float{return $this->baseSalary*(['junior'=>1.0,'middle'=>1.5,'senior'=>2.0][$this->level]);}
 public function getNetSalary():float{return $this->getSalary()-$this->calculateTax($this->getSalary());}
 // Нельзя переопределить final getMaskedPassport(): PHP Fatal error: Cannot override final method.
}