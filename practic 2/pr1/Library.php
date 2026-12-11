<?php
declare(strict_types=1);
class Library {
    private array $books = [];
    public function addBook(Book $book): void { $this->books[] = $book; }
    public function findByAuthor(string $author): array { return array_values(array_filter($this->books, fn(Book $b) => $b->author === $author)); }
    public function count(): int { return count($this->books); }
    public function printAll(): void { foreach ($this->books as $book) echo $book->getInfo() . " (возраст: {$book->getAge()} лет)" . PHP_EOL; }
    public function getOldest(): ?Book { return $this->books ? array_reduce($this->books, fn($old,$b) => !$old || $b->year < $old->year ? $b : $old) : null; }
}