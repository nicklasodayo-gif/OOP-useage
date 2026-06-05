<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Learning OOP</title>
</head>
<body>
<a href="new.php">midday test</a>
<h2>I am learning OOP</h2>

<?php
// Class definition
class Student {

    public $name;
    public $course;

    // method
    public function introduce() {
        echo "My name is " . $this->name . "<br>";
        echo "My course is " . $this->course . "<br>";
    }
}

// Create object
$student1 = new Student();

// set properties
$student1->name = "John";
$student1->course = "Web Design";

// call method
$student1->introduce();

?>

</body>
</html>