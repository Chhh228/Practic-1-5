<?php
declare(strict_types=1);
$discount=0.9;
$applyDiscount=fn(float $price):float=>$price*$discount;
echo $applyDiscount(1000).' / '.$applyDiscount(2500).PHP_EOL;
$discount=0.5;
echo $applyDiscount(1000).PHP_EOL;
// fn захватывает внешнюю переменную автоматически по значению в момент создания функции,
// поэтому последующее изменение $discount не меняет уже захваченное значение 0.9.
$rate=92.5;
$toRubles=fn(float $price):float=>$price*$discount*$rate;
echo 'В рублях со скидкой: '.$toRubles(10).PHP_EOL;
