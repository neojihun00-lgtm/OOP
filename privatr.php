<?php
class student {
    private $name;

    private function set_name($name) {
        $this->name = $name;
    }

    private function get_name() {
        return $this->name;
    }

    // public wrapper method
    public function registerStudent($name) {
        $this->set_name($name);
    }

    public function showStudent() {
        return $this->get_name();
    }
}

$obj = new student();
$obj->registerStudent("Faraz");
echo $obj->showStudent();

//reading assignment
//1.innner function
//2.interfaces
//3.abstract classes
//4.non-abstract method in abstract
echo "<br>";
?>
<?php
class BankAccount {
    private function calculateInterest() {
        echo "Interest calculated privately!";
    }

    public function showInterest() {
        // yahan private method use ho sakta hai
        $this->calculateInterest(); 
    }
}

$obj = new BankAccount();
// $obj->calculateInterest(); // ❌ Error – private method class ke bahar se access nahi hoti
$obj->showInterest(); // ✅ Output: Interest calculated privately!
?>

