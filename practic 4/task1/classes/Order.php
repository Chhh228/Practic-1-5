<?php
declare(strict_types=1);
class Order {public function __construct(public User $user,public array $products){} public function getTotal():float{return array_sum(array_map(fn(Product $p)=>$p->price,$this->products));}}