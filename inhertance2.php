<?php
// ===== Parent Class =====
class Student {
    public $name;
    public $rollNo;
    public $className;

    public function __construct($name, $rollNo, $className) {
        $this->name = $name;
        $this->rollNo = $rollNo;
        $this->className = $className;
    }

    public function showStudentInfo() {
        echo "Name: $this->name <br>";
        echo "Roll No: $this->rollNo <br>";
        echo "Class: $this->className <br><br>";
    }
}

// ===== Child Class 1 =====
class Marks extends Student {
    public $subjects = [];

    public function addSubjectMarks($subject, $marks) {
        $this->subjects[$subject] = $marks;
    }

    public function showMarks() {
        echo "<strong>Marks Details:</strong><br>";
        foreach ($this->subjects as $subject => $marks) {
            echo "$subject: $marks <br>";
        }
        echo "<br>";
    }
}

// ===== Child Class 2 =====
class Result extends Marks {
    public function calculateResult() {
        $total = array_sum($this->subjects);
        $count = count($this->subjects);
        $percentage = $total / ($count * 100) * 100;

        echo "Total Marks: $total / " . ($count * 100) . "<br>";
        echo "Percentage: " . round($percentage, 2) . "%<br>";

        if ($percentage >= 90) {
            $grade = "A+";
        } elseif ($percentage >= 80) {
            $grade = "A";
        } elseif ($percentage >= 70) {
            $grade = "B";
        } elseif ($percentage >= 60) {
            $grade = "C";
        } elseif ($percentage >= 50) {
            $grade = "D";
        } else {
            $grade = "F (Fail)";
        }

        echo "Grade: $grade<br>";
    }
}

// ===== Example Usage =====

// Step 1: Student create karo
$student = new Result("Rafay", 30, "10th Grade");

// Step 2: Subjects aur Marks add karo
$student->addSubjectMarks("English", 85);
$student->addSubjectMarks("Math", 90);
$student->addSubjectMarks("Physics", 75);
$student->addSubjectMarks("Chemistry", 68);
$student->addSubjectMarks("Computer", 95);

// Step 3: Output dikhao
$student->showStudentInfo();
$student->showMarks();
$student->calculateResult();
?>
