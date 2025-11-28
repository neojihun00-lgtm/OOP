<?php
//parent class
Class Signup {
    public $username;
    public $password;
    public function register($username, $password) {
        $this->username = $username;
        $this->password = $password;
        echo "User registered successfully!<br>";
    }
}
//child class inheriting from sigup 
Class Login extends Signup {
    public function userLogin($username, $password) {
    //check if login details match the registered ones
    if($this->username === $username && $this->password ===$password) {
        echo "Login successfull Welcome, $username";
    } else {
        echo "Invalid login details .";
       }
    }
}
//object create 
$user = new Login();

//pehle user signup kare ga
$user->register("Rafay", "12345");

// ab wah user login kare ga
$user->userLogin("Rafay", "12345");
?>

