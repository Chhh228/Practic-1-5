<?php
declare(strict_types=1);
spl_autoload_register(function(string $class):void{$prefix='App\\';if(!str_starts_with($class,$prefix))return;$file=__DIR__.'/src/'.str_replace('\\','/',substr($class,strlen($prefix))).'.php';if(is_file($file))require $file;});
use App\Models\Product;use App\Services\PriceFormatter;
$product=new Product('Ноутбук',1250.5);echo $product->title.' — '.PriceFormatter::format($product->price).PHP_EOL;