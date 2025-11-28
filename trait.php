<?php
trait logger{
    public function logMessage($msg){
        echo "log: " . $msg . "<br>";
    }
}
class User {
    use logger;

    public function createUser(){
        echo "User created";
        echo "<br>";
        $this->logMessage("User created successfully");
    }
}
class Product {
    use logger;

    public function createProduct(){
        echo "Product created";
        echo "<br>";
        $this->logMessage("Product created successfully");
    }
}
//Test code
$user = new User();
$user->createUser();
$product= new Product();
$product->createProduct();