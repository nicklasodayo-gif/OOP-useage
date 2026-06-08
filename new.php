<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Search</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 20px;
            background: aqua:
        }

        input {
            padding: 10px;
            width: 250px;
        }

        button {
            padding: 10px 15px;
            cursor: pointer;
        }

        .student {
            margin: 10px 0;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .not-found {
            color: red;
        }
    </style>
</head>
<body>

    <h1>Search Student</h1>

    <form method="POST">
        <input
            type="text"
            name="search"
            placeholder="Search by name or course"
            required
        >

        <button type="submit">Search</button>
    </form>

    <hr>

    <?php

class Student {
    public $name;
    public $course;

    public function __construct($name, $course) {
        $this->name = $name;
        $this->course = $course;
    }
}

$students = [
    new Student("John", "Web Design"),
    new Student("Mary", "UI/UX Design"),
    new Student("David", "WordPress Development"),
    new Student("Brian", "Graphic Design"),
    new Student("Faith", "Software Engineering")
];

?>

    <?php

        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search"])) {

    $search = strtolower(trim($_POST["search"]));
    $found = false;

        echo "<h2>Search Results</h2>";

        foreach ($students as $student) {

            if (
                strpos(strtolower($student->name), $search) !== false ||
                strpos(strtolower($student->course), $search) !== false
            ) {

                echo "<div class='student'>";
                echo "<strong>Name:</strong> " . $student->name . "<br>";
                echo "<strong>Course:</strong> " . $student->course;
                echo "</div>";

                $found = true;
            }
        }

        if (!$found) {
            echo "<p class='not-found'>No matching student or course found.</p>";
        }
    }

    ?>

</body>
</html>