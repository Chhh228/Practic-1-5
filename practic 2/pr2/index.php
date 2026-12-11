<?php
declare(strict_types=1);
require __DIR__.'/autoload.php';
use Shop\Models\{Customer,Product};
use Shop\Services\Cart;
use Shop\Helpers\PriceFormatter;
$customer=new Customer('Иван','ivan@example.com'); $cart=new Cart($customer);
$cart->add(new Product('Клавиатура',2500),1);
$cart->add(new Product('Мышь',1200),2);
$cart->add(new Product('Коврик',750),1);
echo "Покупатель: {$customer->name}".PHP_EOL;
echo "Итого: ".PriceFormatter::format($cart->getTotal()).PHP_EOL;
// Несуществующий Shop\Models\Order вызвал бы Error: Class "Shop\Models\Order" not found.
