<?php
declare(strict_types=1);
require __DIR__.'/Book.php'; require __DIR__.'/Library.php';
$library = new Library();
$books = [
 new Book('Мастер и Маргарита','М. Булгаков',1967,480),
 new Book('Собачье сердце','М. Булгаков',1925,160),
 new Book('Преступление и наказание','Ф. Достоевский',1866,672),
 new Book('Идиот','Ф. Достоевский',1869,640),
 new Book('Евгений Онегин','А. Пушкин',1833,224),
];
foreach ($books as $book) $library->addBook($book);
$library->printAll();
echo "Книг: ".$library->count().PHP_EOL;
echo "Булгаков: ".implode(', ',array_map(fn($b)=>$b->title,$library->findByAuthor('М. Булгаков'))).PHP_EOL;
echo "Самая старая: ".$library->getOldest()?->title.PHP_EOL;
$b1=$books[0]; $b2=$b1; $b3=clone $b1; $b1->title='Новое название';
echo "b1={$b1->title}; b2={$b2->title}; b3={$b3->title}".PHP_EOL;