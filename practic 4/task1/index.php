<?php
declare(strict_types=1);
spl_autoload_register(function(string $class):void{$path=__DIR__.'/classes/'.$class.'.php';if(is_file($path))require $path;});
$user=new User('Иван','ivan@example.com');$items=[new Product('Книга',500),new Product('Рюкзак',2500)];$order=new Order($user,$items);
echo $user->getInfo().PHP_EOL;echo 'Заказ: '.$order->getTotal().' руб.'.PHP_EOL;