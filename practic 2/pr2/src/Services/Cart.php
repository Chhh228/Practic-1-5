<?php
declare(strict_types=1);
namespace Shop\Services;
use Shop\Models\Customer; use Shop\Models\Product;
class Cart {
 private array $items=[];
 public function __construct(public Customer $customer) {}
 public function add(Product $p,int $qty):void { if($qty<1) throw new \InvalidArgumentException('Количество должно быть положительным'); $this->items[]=[$p,$qty]; }
 public function getTotal():float { return array_reduce($this->items,fn($s,$i)=>$s+$i[0]->price*$i[1],0.0); }
}