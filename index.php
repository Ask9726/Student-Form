<?php
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dateOfBirth = $_POST['date of birth'];
$course = $_POST['course'];

echo "Welcome " . $name . "!<br>";
echo "Age: " . $age . "<br>";
echo "Gender: " . $gender . "<br>";
echo "Email: " . $email . "<br>";
echo "Phone: " . $phone . "<br>";
echo "Date of Birth: " . $dateOfBirth . "<br>";
echo "Course: " . $course . "<br>";

?>