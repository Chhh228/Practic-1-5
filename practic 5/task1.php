<?php
declare(strict_types=1);
$square=fn(int $n):int=>$n*$n;
$isEven=fn(int $n):bool=>$n%2===0;
$greet=fn(string $name):string=>"Привет, {$name}!";
$max=fn(int $a,int $b):int=>$a>$b?$a:$b;
echo $square(4).' / '.$square(7).PHP_EOL;
echo ($isEven(8)?'чётное':'нечётное').' / '.($isEven(5)?'чётное':'нечётное').PHP_EOL;
echo $greet('Анна').' / '.$greet('Иван').PHP_EOL;
echo $max(8,3).' / '.$max(2,9).PHP_EOL;
// Классический вариант square: $squareClassic = function(int $n): int { return $n * $n; };
// fn короче: одно выражение возвращается автоматически.
