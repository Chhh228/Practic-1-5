<?php
declare(strict_types=1);
$students=[['name'=>'Анна','grade'=>4.5],['name'=>'Борис','grade'=>3.2],['name'=>'Вера','grade'=>4.8],['name'=>'Глеб','grade'=>2.9]];
$byGrade=$students;usort($byGrade,fn($a,$b)=>$b['grade']<=>$a['grade']);
echo "Рейтинг:\n";foreach($byGrade as $s)echo $s['name'].' — '.$s['grade'].PHP_EOL;
$byName=$students;usort($byName,fn($a,$b)=>strcmp($a['name'],$b['name']));
echo "По алфавиту: ".implode(', ',array_map(fn($s)=>$s['name'],$byName)).PHP_EOL;
$greaterThan=fn($limit)=>fn($student)=>$student['grade']>$limit;
$top=array_filter($students,$greaterThan(4.0));
echo 'Выше 4.0: '.implode(', ',array_map(fn($s)=>$s['name'],$top)).PHP_EOL;
echo 'Количество: '.count($top).PHP_EOL;
