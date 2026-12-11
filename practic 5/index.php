<?php
declare(strict_types=1);
foreach(['task1.php','task2.php','task3.php','task4.php','task5.php'] as $task){echo "\n===== {$task} =====\n";require __DIR__.'/'.$task;}
