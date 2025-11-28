<?php
class example {
    public $name;
    function  __construct ($name) {
    $this ->name=$name;
    }
    function get_name(){
    return $this->name;
    }
}
$alpha = new Example ("Alpha");
echo $alpha->get_name();
?>