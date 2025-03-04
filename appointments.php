<?php

include_once("config.php");

$file_path = 'php-email-form.php';

if (!file_exists($file_path)) {
    die("Error: File $file_path not found!");
} else {
    include($file_path);
}

if(empty($_SESSION['username'])){
   header("Location: login.php");
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!empty($name) && !empty($email) && !empty($date) && !empty($time)) {
        echo "<script>alert('You need to fill all the fields.'); window.history.back();</script>";
    }
    else{
        $sql = "INSERT INTO appointments (name, email, date, time) VALUES (:name, :email, :date, :time)";
        $insertSQL = $conn->prepare($sql);
        $insertSQL->bindParam(':name', $name);
        $insertSQL->bindParam(':email', $email);
        $insertSQL->bindParam(':date', $date);
        $insertSQL->bindParam(':time', $time);

        if ($insertSQL->execute()) {
            echo "<script>alert('Values added successfully!'); window.location.href='dashboard.php';</script>";
        } else {
            echo "<script>alert('Error adding values. Please try again.'); window.history.back();</script>";
        }
    }
}



// Fetch all appointments
// $sql = "SELECT * FROM appointments ORDER BY date, time";
// $appointments = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
// ?>
