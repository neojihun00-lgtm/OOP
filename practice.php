<?php
//class and object
class fruit{
    public $name;
    public $color;

       function set_name($name){
        $this->name=$name;
       }
       function get_name(){
        return $this->name;
       }
       function set_color($color){
        $this->color=$color;
       }
       function get_color(){
        return $this->color;
       }
}
$apple = new fruit();
$apple->set_name("Apple");
$apple->set_color("Red");
echo "Fruit Name: " . $apple->get_name();
echo"<br>";
echo"Fruit Color: " . $apple->get_color();
echo "<br>";
//constructor
class animal{
    public $name;
    public $color;
       
       function __construct($name,$color){
        $this->name=$name;
        $this->color=$color;
       }
       function get_name(){
        return $this->name;
       }
       function get_color(){
        return $this->color;
       }
    }
    $parrot = new animal("Parrot","Green");
    echo "Animal Name:".$parrot->get_name();
    echo "<br>";
    echo "Animal Color:".$parrot->get_color();
    echo "<br>";
    //Destructor
    class Car{
        public $name;
        public $color;

            function __construct($name,$color){
            $this->name=$name;
            $this->color=$color;
    }
            function __destruct(){
                echo "The name of car is {$this->name} and the color of car is {$this->color}";
            }
        }

        $parado = new Car("Parado","Black");

        
    
            


?>