<?php
declare(strict_types=1);
require __DIR__.'/Manager.php'; require __DIR__.'/Developer.php';
$staff=[new Employee('Алексей',60000,'123456789012'),new Manager('Мария',90000,'123456789013',4),new Developer('Иван',80000,'123456789014','senior')];
$staff[0]->raiseSalary(10);
foreach($staff as $e) printf("%s (%s): до налога %.2f, после %.2f, паспорт %s\n",$e->name,$e::class,$e->getSalary(),$e->getNetSalary(),$e->getMaskedPassport());
// Эксперименты: $e->baseSalary (снаружи) недоступно; $this->baseSalary доступно Manager;
// $this->passport недоступно даже Manager; calculateTax доступен наследнику, но не снаружи;
// validatePercent недоступен наследнику, так как private.
