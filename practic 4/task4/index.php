<?php
declare(strict_types=1);
abstract class Employee {
 private static int $employeeCount=0; public const MIN_BONUS=500;
 public function __construct(protected string $name,protected float $salary){self::$employeeCount++;}
 abstract public function calculateBonus():float;
 public function getInfo():string{return sprintf('%s — оклад %.2f, премия %.2f',$this->name,$this->salary,$this->calculateBonus());}
 public static function getEmployeeCount():int{return self::$employeeCount;}
 public function getPayout():float{return $this->salary+$this->calculateBonus();}
}
class Manager extends Employee {public function calculateBonus():float{return max(self::MIN_BONUS,$this->salary*0.20);}}
class Developer extends Employee {public function __construct(string $name,float $salary,private int $experienceYears){parent::__construct($name,$salary);}public function calculateBonus():float{return max(self::MIN_BONUS,$this->salary*0.15+1000*$this->experienceYears);}}
$staff=[new Manager('Анна',60000),new Manager('Олег',45000),new Developer('Иван',70000,3),new Developer('Мария',50000,1)];
$total=array_sum(array_map(fn(Employee $e)=>$e->getPayout(),$staff));
foreach($staff as $e)echo $e->getInfo().PHP_EOL;
echo 'Общие выплаты: '.number_format($total,2,'.',' ').PHP_EOL.'Сотрудников: '.Employee::getEmployeeCount().PHP_EOL;
