<?php
declare(strict_types=1);
spl_autoload_register(function(string $class):void{$prefix='App\\';if(!str_starts_with($class,$prefix))return;$file=__DIR__.'/src/'.substr($class,strlen($prefix)).'.php';if(is_file($file))require $file;});
use App\{Book,Electronics,Product};
$catalog=[new Book('PHP для начинающих',900),new Book('ООП на PHP',1200),new Electronics('Наушники',3500,5),new Electronics('Монитор',18000,10),new Book('Алгоритмы',1500)];
$total=0;foreach($catalog as $item){echo $item->getInfo().PHP_EOL;$total+=$item->getFinalPrice();}
echo 'Сумма каталога: '.number_format($total,2,'.',' ').PHP_EOL.'Товаров: '.Product::getCount().PHP_EOL;
