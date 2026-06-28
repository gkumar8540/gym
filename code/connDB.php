<?php
$questions = array();

$host = 'localhost';
$dbname = 'gymdb';
$username = 'root';
$password = '';

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";

try {
    // Create PDO connection
    $db = new PDO($dsn, $username, $password);

    // Set error mode to exception
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Stop the script and show error
    die("Database Connection Failed: " . $e->getMessage());
}
?>
