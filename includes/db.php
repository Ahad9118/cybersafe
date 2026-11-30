
<?php
$host = "localhost";
$dbname = "cybersafe_db";
$username = "root";
$password = "9211";

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>
