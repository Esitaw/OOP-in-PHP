<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($courseName) {
        if (!in_array($courseName, $this->courses)) {
            $this->courses[] = $courseName;
            echo "Course '$courseName' has been added for {$this->name}.<br>";
        } else {
            echo "Course '$courseName' is already enrolled.<br>";
        }
    }

    public function deleteCourse($courseName) {
        $key = array_search($courseName, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
            $this->courses = array_values($this->courses); 
            echo "Course '$courseName' has been deleted from {$this->name}'s courses.<br>";
        } else {
            echo "Course '$courseName' not found.<br>";
        }
    }

    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    public function displayInfo() {
        echo "<strong>Student:</strong> {$this->name}<br>";
        echo "<strong>Enrolled Courses:</strong> " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "<br>";
        echo "<strong>Total Enrollment Fee:</strong> " . $this->getTotalFee() . " PHP<br><br>";
    }
}

$student = new Student("Juan Dela Cruz");

$student->addCourse("Mathematics");
$student->addCourse("English");
$student->addCourse("Science");

$student->displayInfo();

$student->deleteCourse("English");

$student->displayInfo();
?>
