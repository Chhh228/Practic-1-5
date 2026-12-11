<?php
declare(strict_types=1);
// Задача 1.1 — транспорт
class Vehicle {
 public function __construct(protected string $brand, protected int $maxSpeed) {}
 public function getInfo():string{return "Марка: {$this->brand}, макс. скорость: {$this->maxSpeed} км/ч";}
}
class Car extends Vehicle {
 public function __construct(string $brand,int $maxSpeed,private string $fuelType){parent::__construct($brand,$maxSpeed);}
 public function getInfo():string{return parent::getInfo().", топливо: {$this->fuelType}";}
}
class Airplane extends Vehicle {
 public function __construct(string $brand,int $maxSpeed,private float $wingspan){parent::__construct($brand,$maxSpeed);}
 public function getInfo():string{return parent::getInfo().", размах крыльев: {$this->wingspan} м";}
}
$vehicles=[new Car('Toyota',220,'бензин'),new Airplane('Boeing 737',850,35.8)];
foreach($vehicles as $v){echo $v->getInfo().PHP_EOL;var_dump($v instanceof Vehicle);}

// Задача 1.2 — сотрудники
abstract class Employee {
 public function __construct(protected string $name,protected float $baseSalary){}
 abstract public function calculateSalary():float;
 public function getName():string{return $this->name;}
}
class Manager extends Employee {public function calculateSalary():float{return $this->baseSalary*1.2;}}
class Developer extends Employee {
 private int $overtimeHours=0;
 public function setOvertimeHours(int $hours):void{if($hours<0)throw new InvalidArgumentException();$this->overtimeHours=$hours;}
 public function calculateSalary():float{return $this->baseSalary+$this->overtimeHours*500;}
}
class Intern extends Employee {public function calculateSalary():float{return $this->baseSalary*0.5;}}
function printPayroll(array $employees):void{$sum=0;foreach($employees as $e){$salary=$e->calculateSalary();$sum+=$salary;echo $e->getName().' — '.number_format($salary,2,'.',' ').PHP_EOL;}echo 'ФОТ: '.number_format($sum,2,'.',' ').PHP_EOL;}
$dev=new Developer('Иван',70000);$dev->setOvertimeHours(8);
printPayroll([new Manager('Анна',90000),$dev,new Intern('Пётр',30000)]);
// Employee абстрактный: он задаёт контракт calculateSalary(), поэтому напрямую создать его объект нельзя.

// Задача 2.1 — способы оплаты
interface PaymentInterface {public function pay(float $amount):bool;public function refund(float $amount):bool;public function getMethodName():string;}
class CreditCard implements PaymentInterface {
 public function __construct(private float $limit){}
 public function pay(float $amount):bool{return $amount>0 && $amount<=$this->limit;}
 public function refund(float $amount):bool{return $amount>0;}
 public function getMethodName():string{return 'Банковская карта';}
}
class PayPal implements PaymentInterface {
 public function __construct(private float $balance){}
 public function pay(float $amount):bool{if($amount<=0||$amount>$this->balance)return false;$this->balance-=$amount;return true;}
 public function refund(float $amount):bool{if($amount<=0)return false;$this->balance+=$amount;return true;}
 public function getMethodName():string{return 'PayPal';}
}
class Cash implements PaymentInterface {
 public function pay(float $amount):bool{return $amount>0;}
 public function refund(float $amount):bool{return $amount>0;}
 public function getMethodName():string{return 'Наличные';}
}
function checkout(PaymentInterface $method,float $amount):void{echo $method->getMethodName().': '.($method->pay($amount)?'оплата успешна':'отказ')." ({$amount})".PHP_EOL;}
foreach([new CreditCard(500),new PayPal(300),new Cash()] as $payment){checkout($payment,200);checkout($payment,600);}

// Задача 2.2 — форматирование отчётов
interface ReportFormatterInterface {public function format(array $data):string;}
interface ReportHeaderInterface {public const SEPARATOR='----------------';public function getHeader():string;}
class HtmlFormatter implements ReportFormatterInterface {public function format(array $data):string{return '<ul><li>'.implode('</li><li>',array_map('htmlspecialchars',$data)).'</li></ul>';}}
class CsvFormatter implements ReportFormatterInterface {public function format(array $data):string{return implode(';',$data);}}
class SalesReport implements ReportFormatterInterface,ReportHeaderInterface {
 public function __construct(private array $sales){}
 public function getHeader():string{return 'Отчёт о продажах за текущий период';}
 public function format(array $data=[]):string{$rows=$data?:$this->sales;return implode(PHP_EOL,array_map(fn($r)=>"Продукт: {$r['product']} — сумма: {$r['sum']} руб.",$rows));}
}
function renderReport(ReportFormatterInterface $report):void{echo $report->format([]).PHP_EOL;}
$sales=[['product'=>'Книга','sum'=>1200],['product'=>'Ручка','sum'=>150]];
$report=new SalesReport($sales);echo $report->getHeader().PHP_EOL;renderReport($report);echo ReportHeaderInterface::SEPARATOR.PHP_EOL;
echo (new HtmlFormatter())->format(['один','два']).PHP_EOL;(new CsvFormatter())->format(['a','b']);

// Задача 3.1 — логирование
trait LoggerTrait {
 private array $logs=[];
 public function log(string $message):void{$this->logs[]=date('[Y-m-d H:i:s] ').$message;}
 public function getLogs():array{return $this->logs;}
 public function clearLogs():void{$this->logs=[];}
}
class UserService {use LoggerTrait;public function register(string $username):void{$this->log("Зарегистрирован пользователь {$username}");}}
class OrderService {use LoggerTrait;public function createOrder(int $orderId,float $total):void{$this->log("Создан заказ №{$orderId} на {$total} руб.");}}
$us=new UserService();$os=new OrderService();$us->register('ivan');$us->register('anna');$os->createOrder(15,2400);
echo "Логи пользователей: ".json_encode($us->getLogs(),JSON_UNESCAPED_UNICODE).PHP_EOL;
echo "Логи заказов: ".json_encode($os->getLogs(),JSON_UNESCAPED_UNICODE).PHP_EOL;
$us->clearLogs();echo 'После очистки: '.count($us->getLogs()).' / '.count($os->getLogs()).PHP_EOL;
// Трейт удобнее наследования: сервисы не связаны отношением «является», но повторно используют поведение.

// Задача 3.2 — конфликты трейтов
trait JsonExportTrait {
 public function export():string{return (string)json_encode(get_object_vars($this),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT);}
 public function getFormat():string{return 'JSON';}
}
trait XmlExportTrait {
 public function export():string{$out='<product>';foreach(get_object_vars($this) as $k=>$v)$out.="<$k>".htmlspecialchars((string)$v)."</$k>";return $out.'</product>';}
 public function getFormat():string{return 'XML';}
}
trait PriceTrait {public function getPriceWithTax(float $tax):float{return $this->price*(1+$tax);}}
class Product {
 use JsonExportTrait,XmlExportTrait,PriceTrait {
  JsonExportTrait::export insteadof XmlExportTrait;
  XmlExportTrait::export as exportToXml;
  JsonExportTrait::getFormat insteadof XmlExportTrait;
  XmlExportTrait::getFormat as getXmlFormat;
 }
 public function __construct(public string $name,public float $price){}
 public function getFormat():string{return 'Product format';}
}
$product=new Product('Монитор',25000);
echo $product->export().PHP_EOL;echo $product->exportToXml().PHP_EOL;
echo $product->getFormat().' / '.$product->getXmlFormat().PHP_EOL;
echo 'Цена с налогом: '.$product->getPriceWithTax(0.2).PHP_EOL;
// Метод самого класса имеет приоритет над методом трейта, поэтому вызывается Product::getFormat().
