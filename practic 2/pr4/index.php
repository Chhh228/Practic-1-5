<?php
declare(strict_types=1);
require __DIR__.'/QueryBuilder.php';
echo QueryBuilder::table('users')->select('id','name','email')->where('age','>=',18)->where('city','=','Москва')->orderBy('name')->limit(10).PHP_EOL;
echo QueryBuilder::table('products')->where('price','<',1000)->orderBy('price','DESC')->toSql().PHP_EOL;
echo QueryBuilder::table('orders')->select('id','total')->whereStatus('done')->limit(5).PHP_EOL;
foreach([fn()=>QueryBuilder::table('users')->orderBy('name','SIDEWAYS'),fn()=>QueryBuilder::table('users')->limit(0),fn()=>QueryBuilder::table('users')->where('age','BETWEEN',2)] as $test) { try{$test();}catch(InvalidArgumentException $e){echo "Проверка: ".$e->getMessage().PHP_EOL;} }
