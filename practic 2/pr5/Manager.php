<?php
declare(strict_types=1);
require_once __DIR__.'/Employee.php';
class Manager extends Employee {
 public function __construct(string $name,float $salary,string $passport,private int $teamSize){parent::__construct($name,$salary,$passport);}
 public function getSalary():float{$gross=$this->baseSalary+5000*$this->teamSize;return $gross;}
 public function getNetSalary():float{return $this->getSalary()-$this->calculateTax($this->getSalary());}
}