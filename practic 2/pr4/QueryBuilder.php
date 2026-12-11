<?php
declare(strict_types=1);
class QueryBuilder {
 private string $table=''; private array $columns=['*']; private array $where=[]; private ?string $order=null; private ?int $limitValue=null;
 public static function table(string $name):static { if(!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/',$name)) throw new InvalidArgumentException('Некорректная таблица'); $q=new static(); $q->table=$name; return $q; }
 public function select(string ...$columns):static { $this->columns=$columns ?: ['*']; return $this; }
 private function quote(string|int $v):string { return is_int($v)?(string)$v:"'".str_replace("'","''",$v)."'"; }
 public function where(string $column,string $operator,string|int $value):static { if(!in_array(strtoupper($operator),['=','!=','>','<','>=','<=','LIKE'],true)) throw new InvalidArgumentException('Недопустимый оператор'); $this->where[]="$column ".strtoupper($operator).' '.$this->quote($value); return $this; }
 public function orderBy(string $column,string $direction='ASC'):static { $direction=strtoupper($direction); if(!in_array($direction,['ASC','DESC'],true)) throw new InvalidArgumentException('Направление должно быть ASC или DESC'); $this->order="$column $direction"; return $this; }
 public function limit(int $count):static { if($count<=0) throw new InvalidArgumentException('LIMIT должен быть больше 0'); $this->limitValue=$count; return $this; }
 public function toSql():string { $sql='SELECT '.implode(', ',$this->columns).' FROM '.$this->table; if($this->where)$sql.=' WHERE '.implode(' AND ',$this->where); if($this->order)$sql.=' ORDER BY '.$this->order; if($this->limitValue)$sql.=' LIMIT '.$this->limitValue; return $sql; }
 public function __toString():string { return $this->toSql(); }
 public function __call(string $name,array $args):mixed { if(str_starts_with($name,'where') && strlen($name)>5) return $this->where(strtolower(substr($name,5)),'=',$args[0]??''); throw new BadMethodCallException("Метод {$name} не найден"); }
}