<?php
class User {
    public $name;

    public function __construct($name = "Guest") {
        $this->name = $name;
    }
}

// Tidak perlu class Main
$u1 = new User();
$u2 = new User("Andi");

echo $u1->name; // Guest
echo $u2->name; // Andi
