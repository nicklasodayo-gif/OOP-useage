<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>mid day assignment</title>
</head>
<body>
    <a href="index.php">main work</a>
    <h1>my first oop class</h1>
    <?php
    class student{
        public $name;
        public $course;

        public function introduce() {
            echo "My name is " . $this->name . "<br>";
        echo "My course is " . $this->course . "<br>";
        }
    }
    
    $student1 = new student();
    $student1 -> name = "John";
    $student1 -> course = "web design";
    $student1->introduce();

    $student2 = new student();
    $student2 -> name = "Mary";
    $student2 -> course ="UI/UX design";
    $student2->introduce();
    
    $student3 = new student();
    $student3 -> name = "David";
    $student3 -> course ="wordpress development";
    $student3->introduce();
    
    ?>
</body>
</html>