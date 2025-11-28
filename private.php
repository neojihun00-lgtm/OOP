<?php
class fruit {
    public $name;
    protected $color;
    private $weight;

    public function set_name($name) {
        $this->name = $name;
    }

    protected function set_color($color) {
        $this->color = $color;
    }

    private function set_weight($weight) {
        $this->weight = $weight;
    }

    public function get_name() {
        return $this->name;
    }

    protected function get_color() {
        return $this->color;
    }

    private function get_weight() {
        return $this->weight;
    }

    // Public method to set protected + private properties
    public function setFruitDetails($color, $weight) {
        $this->set_color($color);
        $this->set_weight($weight);
    }

    // Public method to get protected + private values
    public function getFruitDetails() {
        return "Color: $this->color, Weight: $this->weight";
    }
}

$mango = new fruit();
$mango->set_name("Apple");
$mango->setFruitDetails("Red", "300g");

echo $mango->get_name();
echo "<br>";
echo $mango->getFruitDetails();
?>
