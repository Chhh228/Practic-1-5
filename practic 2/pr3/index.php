<?php
declare(strict_types=1);
require __DIR__.'/Student.php';
$students=[
 new Student(101,'Иванов','Иван',1),new Student(102,'Петрова','Анна',2),
 new Student(103,'Сидоров','Пётр',3),new Student(104,'Смирнова','Мария',4)
];
$students[0]->email='ivan@example.com'; $students[1]->email='anna@example.com'; $students[2]->email='petr@example.com';
$students[0]->grades=[5,4,5]; $students[1]->grades=[4,5,5]; $students[2]->grades=[3,4,4]; $students[3]->grades=[5,5,5];
echo "Университет: ".Student::$university.PHP_EOL;
printf("%-8s %-25s %-6s %-25s %s\n",'Билет','ФИО','Курс','Почта','Средний');
foreach($students as $s) printf("%-8d %-25s %-6d %-25s %.2f\n",$s->id,$s->lastName.' '.$s->firstName,$s->course,$s->email ?? 'не указана',$s->average());
echo "Всего студентов: ".Student::$totalStudents.PHP_EOL;
Student::$university='Новый университет'; echo "Новое название видно всем: ".Student::$university.PHP_EOL;
var_dump($students[0]); print_r(get_object_vars($students[0]));
// Эксперименты (раскомментируйте по одному): $students[0]->id=9; // Error: readonly
// $students[0]->course='два'; // TypeError при strict_types=1
// new Student(105,'Тест','Тест',7); // InvalidArgumentException: курс 1..4
