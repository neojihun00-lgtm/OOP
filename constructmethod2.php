<?php
class city{
    public $name;
     public $country;
    function  __construct ($name, $country) {
    $this ->name=$name;
    $this ->country=$country;
    }
    function get_name(){
    return $this->name;
    }
    function get_country(){
    return $this->country;
}
}
$london = new city ("London", "England");
echo $london->get_name();
echo "<br>";
echo $london->get_country();
?>