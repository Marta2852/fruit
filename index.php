<?php

require_once "Apple.php";
require_once "Lemon.php";
require_once "Tangerine.php";
require_once "Table.php";

$apple = new Apple("Red", 150, 10);
$tangerine = new Tangerine("Orange", 120, 6);
$lemon = new Lemon("Yellow", 100, 3);

$fruits = [$apple, $tangerine, $lemon];

$table = new Table(80, 1500, $fruits);

foreach ($table->fruits as $fruit) {
    echo $fruit->ripen();
    echo "<br>";
}

echo Fruit::becomeHealthy();
