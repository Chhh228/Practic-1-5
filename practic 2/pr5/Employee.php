<?php
declare(strict_types=1);
class Employee {
 public string $name; protected float $baseSalary; private string $passport; private array $salaryHistory=[];
 public function __construct(string $name,float $salary,string $passport){$this->name=$name;$this->baseSalary=$salary;$this->passport=$passport;}
 public function getSalary():float{return $this->baseSalary;}
 public function raiseSalary(float $percent):void{$this->validatePercent($percent);$old=$this->baseSalary;$this->baseSalary*=1+$percent/100;$this->salaryHistory[]=['from'=>$old,'to'=>$this->baseSalary,'percent'=>$percent];}
 final public function getMaskedPassport():string{return '**** **'.substr(preg_replace('/\D/','',$this->passport),-4);}
 public function getSalaryHistory():array{return $this->salaryHistory;}
 protected function calculateTax(float $amount):float{return $amount*0.13;}
 private function validatePercent(float $p):void{if($p<1||$p>50)throw new InvalidArgumentException('Повышение должно быть от 1 до 50%');}
 public function getNetSalary():float{return $this->getSalary()-$this->calculateTax($this->getSalary());}
}