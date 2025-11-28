<?php
class student{
    public $name;
    public function set_name($name){
        $this->name=$name;
    }
    public function get_name(){
        return $this->name;
    }
}
$obj= new student();
$obj->set_name("Rafay");
echo $obj->get_name();
?>