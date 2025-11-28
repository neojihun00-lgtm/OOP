<?php
class City {
    //  propertities
    public $name;
    public $country;
    //methods
    function set_name($name) {
        //here "this" is a reference key
        $this ->name = $name;
    }

    function set_country($country) {
       $this ->country=$country;
    }

    function get_name() {
        return $this->name;
    }
    function get_country() {
        return$this->country;
    }
}
//creating object of class  
$Newyork =new city() ;
$America = new city();
$Newyork->set_name("New York");
$America->set_country("America");
echo $Newyork->get_name();
echo "<br>";
echo $America->get_country();
?>