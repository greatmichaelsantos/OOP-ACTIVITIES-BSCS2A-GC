<?php
class Pokemon {
    public $name;
    public $type;
    public $level;
    public $hp;

    public function __construct($pname, $ptype, $plevel, $php) {
        $this->name = $pname;
        $this->type = $ptype;
        $this->level = $plevel;
        $this->hp = $php;
    }

    public function attack() {
        echo $this->name . " attacks with a " . $this->type . " move!<br>";
    }

    public function take_damage($damage) {
        $this->hp -= $damage;
        if ($this->hp < 0) $this->hp = 0;
        echo $this->name . " took $damage damage. Remaining HP: " . $this->hp . "<br>";
    }
}

class Trainer {
    public $name;
    public $pokemons = [];

    public function __construct($pname) {
        $this->name = $pname;
    }

    public function catch_pokemon($pokemon) {
        $this->pokemons[] = $pokemon;
        echo $this->name . " caught " . $pokemon->name . "!<br>";
    }

    public function show_pokemons() {
        echo $this->name . "'s Pokemons:<br>";
        foreach ($this->pokemons as $p) {
            echo "- " . $p->name . " (Type: " . $p->type . ", Level: " . $p->level . ", HP: " . $p->hp . ")<br>";
        }
    }
}

class Item {
    public $name;
    public $effect;

    public function __construct($pname, $peffect) {
        $this->name = $pname;
        $this->effect = $peffect;
    }

    public function use_item($pokemon) {
        if ($this->effect == "heal") {
            $pokemon->hp += 20;
            echo $pokemon->name . " healed 20 HP! New HP: " . $pokemon->hp . "<br>";
        }
    }
}

class Gym {
    public $name;
    public $leader;

    public function __construct($pname, $pleader) {
        $this->name = $pname;
        $this->leader = $pleader;
    }

    public function challenge($trainer) {
        echo $trainer->name . " is challenging Gym Leader " . $this->leader . " at " . $this->name . "!<br>";
    }
}

class Battle {
    public $pokemon1;
    public $pokemon2;

    public function __construct($p1, $p2) {
        $this->pokemon1 = $p1;
        $this->pokemon2 = $p2;
    }

    public function start() {
        echo "Battle Start: " . $this->pokemon1->name . " vs " . $this->pokemon2->name . "!<br>";
        $this->pokemon1->attack();
        $this->pokemon2->take_damage(20);

        $this->pokemon2->attack();
        $this->pokemon1->take_damage(15);
    }
}

$pikachu = new Pokemon("Pikachu", "Hybrid Electric/Earth/Fire", 10, 100);
$charmander = new Pokemon("Charmander", "Hybrid Water/Fire/", 8, 90);

$ash = new Trainer("Great Michael G. Santos");
$ash->catch_pokemon($pikachu);
$ash->catch_pokemon($charmander);

echo "<br>";
$ash->show_pokemons();

echo "<br>";
$potion = new Item("Potion", "heal");
$potion->use_item($pikachu);

echo "<br>";
$battle = new Battle($pikachu, $charmander);
$battle->start();

echo "<br>";
$gym = new Gym("Gordon Gollege Gym", "Juan");
$gym->challenge($ash);
?>
