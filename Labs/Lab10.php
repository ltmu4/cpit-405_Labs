<?php
/*
 * Name: Lena Turki Al-Malki
 * Student ID: 2306110
 * Course: CPIT-405
 * Lab 10: PHP and MariaDB
 */

// ===================== Question 1: power function =====================
// Takes two parameters (the base and the exponent) and returns the result.
// It is a recursive function: power(a, n) = a * power(a, n - 1)
function power($base, $exponent)
{
    // any number to the power of 0 is 1 (stops the recursion)
    if ($exponent == 0) {
        return 1;
    }

    // negative exponent: a^-n = 1 / a^n
    if ($exponent < 0) {
        return 1 / power($base, -$exponent);
    }

    return $base * power($base, $exponent - 1);
}

// ===================== Question 2: classes from the diagram =====================
// Person class: a private attribute (name) and two public methods
class Person
{
    private $name; // name: String

    public function __construct($name)
    {
        $this->name = $name;
    }

    // speak()
    public function speak()
    {
        return "Hello, my name is " . $this->name . ".";
    }

    // getName(): String
    public function getName()
    {
        return $this->name;
    }
}

// Professor class inherits from Person (the arrow in the diagram)
class Professor extends Person
{
    private $salary; // salary: Float

    public function __construct($name, $salary)
    {
        // call the constructor of the parent class (Person)
        parent::__construct($name);
        $this->salary = $salary;
    }

    // Teach()
    public function Teach()
    {
        return "Professor " . $this->getName() . " is teaching.";
    }
}

// ===================== Question 3: database connection =====================
// Connects to the database server using PDO (no database name is needed)
function db_connection($host, $port, $username, $password)
{
    $dsn = "mysql:host=$host;port=$port";
    try {
        // Create a PDO connection object and connect to the database server
        $conn = new PDO($dsn, $username, $password);
        // throw exceptions whenever a database error occurs.
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        echo "<p>Connected successfully</p>";
        return $conn;
    } catch (PDOException $e) {
        echo "<p>Connection failed: " . $e->getMessage() . "</p>";
    }
}

// Retrieves the names of all databases using: SHOW DATABASES;
function select_all_databases()
{
    $sql_query = "SHOW DATABASES";
    $stmt = $GLOBALS["conn"]->prepare($sql_query);
    if ($stmt) {
        // execute the prepared statement
        $stmt->execute();
        // fetch the result
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        // return the result
        return $result;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lab 10: PHP and MariaDB</title>
</head>

<body>
    <h1>Lab 10: PHP and MariaDB</h1>

    <h2>Question 1: power function</h2>
    <?php
    echo "<p>power(2, 10) = " . power(2, 10) . "</p>";
    echo "<p>power(5, 3) = " . power(5, 3) . "</p>";
    echo "<p>power(7, 0) = " . power(7, 0) . "</p>";
    echo "<p>power(2, -2) = " . power(2, -2) . "</p>";
    ?>

    <h2>Question 2: Person and Professor classes</h2>
    <?php
    // create a Person object and call its methods
    $person = new Person("Ahmed");
    echo "<p>" . $person->speak() . "</p>";
    echo "<p>Name: " . $person->getName() . "</p>";

    // create a Professor object (it can use the methods of Person too)
    $professor = new Professor("Khalid", 15000.50);
    echo "<p>" . $professor->speak() . "</p>";
    echo "<p>Name: " . $professor->getName() . "</p>";
    echo "<p>" . $professor->Teach() . "</p>";
    ?>

    <h2>Question 3: databases names</h2>
    <?php
    // change the username and password to match your MariaDB settings
    $conn = db_connection("localhost", 3306, "root", "");

    if ($conn) {
        $databases = select_all_databases();

        echo "<ul>";
        foreach ($databases as $database) {
            echo "<li>" . $database["Database"] . "</li>";
        }
        echo "</ul>";
    }
    ?>
</body>

</html>