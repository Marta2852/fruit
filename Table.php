<?php

require_once "Fruit.php";

class Table {

    public function __construct(
        public int $height,
        public int $area,
        public array $fruits
    ) {}
}