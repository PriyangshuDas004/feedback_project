<?php
include 'db.php';

$name = $_POST['name'];
$feedback = $_POST['feedback'];
$rating = $_POST['rating'];

$sql = "INSERT INTO feedback (name, feedback, rating)
        VALUES ('$name', '$feedback', '$rating')";

if (mysqli_query($conn, $sql)) {
    header("Location: thankyou.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>