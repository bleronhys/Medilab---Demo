<?php

include_once("config.php");


if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $date = $_POST['date'];

    if (!empty($name) && !empty($email) && !empty($number) && !empty($date)) {
        echo "<script>alert('You need to fill all the fields.'); window.history.back();</script>";
    }
    else{
        $sql = "INSERT INTO appointments (name, email, number, date) VALUES (:name, :email, :number, :date)";
        $insertSQL = $conn->prepare($sql);
        $insertSQL->bindParam(':name', $name);
        $insertSQL->bindParam(':email', $email);
        $insertSQL->bindParam(':number', $number);
        $insertSQL->bindParam(':date', $date);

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
