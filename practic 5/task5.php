<?php
declare(strict_types=1);
$orders=[
 ['id'=>1,'customer'=>'Иван','total'=>1200,'status'=>'done'],
 ['id'=>2,'customer'=>'Мария','total'=>800,'status'=>'new'],
 ['id'=>3,'customer'=>'Пётр','total'=>3500,'status'=>'done'],
 ['id'=>4,'customer'=>'Анна','total'=>600,'status'=>'cancelled'],
 ['id'=>5,'customer'=>'Олег','total'=>2100,'status'=>'done'],
];
$done=array_filter($orders,fn($o)=>$o['status']==='done');
$revenue=array_reduce($done,fn($sum,$o)=>$sum+$o['total'],0);
echo "Выручка выполненных заказов: {$revenue} руб.".PHP_EOL;
$over1000=array_filter($orders,fn($o)=>$o['total']>1000);
$formatted=array_map(fn($o)=>"Заказ №{$o['id']} — {$o['total']} руб. ({$o['customer']})",$over1000);
foreach($formatted as $line)echo $line.PHP_EOL;
$sortedDone=array_values($done);usort($sortedDone,fn($a,$b)=>$b['total']<=>$a['total']);
echo 'Самый дорогой выполненный: '.($sortedDone[0]['id']??'нет').PHP_EOL;
$customers=array_values(array_unique(array_map(fn($o)=>$o['customer'],$orders)));
echo 'Клиенты: '.implode(', ',$customers).PHP_EOL;
$cancelled=array_filter($orders,fn($o)=>$o['status']==='cancelled');
echo 'Статистика: всего '.count($orders).', выполнено '.count($done).', отменено '.count($cancelled).', выручка '.$revenue.' руб.'.PHP_EOL;
