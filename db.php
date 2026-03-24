 <?php
$conn = new mysqli("localhost", "root", "chandu123", "campus_portal", 3307);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>