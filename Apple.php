<?php

require_once "Fruit.php";

class Apple extends Fruit {

    public function ripen() {
        return "I'm ready to kill Snow White";
    }
}