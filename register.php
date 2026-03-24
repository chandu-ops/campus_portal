 <?php
include "db.php";

if (!isset($_GET['id'])) {
    die("Event ID missing");
}

$event_id = $_GET['id'];

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    $conn->query("INSERT INTO registrations(student_name, student_email, event_id)
                  VALUES('$name','$email','$event_id')");

    header("Location: success.php");
    exit();
}
?>

<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Register for Event</h2>

<form method="post">
    <input type="text" name="name" placeholder="Your Name" required><br><br>
    <input type="email" name="email" placeholder="Your Email" required><br><br>
    <button name="register">Submit</button>
</form>

<a href="index.php">Back</a>
</div>