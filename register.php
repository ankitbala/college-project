<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = md5($_POST['password']);
    $course = $_POST['course'];

    // File upload
    $targetDir = "uploads/";
    $document = $targetDir . basename($_FILES["document"]["name"]);
    move_uploaded_file($_FILES["document"]["tmp_name"], $document);

    $sql = "INSERT INTO users (fullname, email, phone, password, course, document) 
            VALUES ('$fullname','$email','$phone','$password','$course','$document')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful!'); window.location='login.html';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
