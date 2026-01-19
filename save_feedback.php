<?php
include "db.php";

$student_name = $_POST['student_name'];
$email = $_POST['email'];
$message = $_POST['message'];

$query = "INSERT INTO feedback (student_name, email, message)
          VALUES ('$student_name', '$email', '$message')";

if (mysqli_query($conn, $query)) {
    echo "<h2>Feedback submitted successfully</h2>";
    echo "<a href='index.html'>Go Back</a>";
} else {
    echo "Error submitting feedback";
}
?>
