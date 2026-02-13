<?php

$conn = new mysqli("localhost", "contact_user", "password_here", "contact_form");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$city = $_POST['city'];
$medical = $_POST['medical_issues'];
$goal = $_POST['goal'];

$sql = "INSERT INTO contacts (name, email, age, gender, city, medical_issues, goal)
VALUES ('$name', '$email', '$age', '$gender', '$city', '$medical', '$goal')";

if ($conn->query($sql) === TRUE) {
    echo "Form submitted successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
