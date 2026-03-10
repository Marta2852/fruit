<?php

require_once "Seed.php";
require_once "Table.php";

abstract class Fruit {

    private array $seeds = [];

    public function __construct(
        public string $color,
        protected float $weight,
        public int $seedCount
    ) {

        for ($i = 0; $i < $seedCount; $i++) {
            $this->seeds[] = new Seed(
                diameter: 0.5,
                weight: 0.2,
                color: 'Brown'
            );
        }

    }

    abstract public function ripen();

    public static function becomeHealthy(): string
    {
        return 'Eat fruit every day!';
    }
}