<?php
    include_once("config.php");


    if(isset($_POST['submit'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $date = $_POST['date'];
        $time = $_POST['time'];

        if (empty($name) || empty($email) || empty($number) || empty($date)) {
            echo "Empty values!";
        }
        else{
            echo $date;

            $sql = "INSERT INTO appointments (name, email, number, date, time) VALUES (:name, :email, :number, :date, :time)";
            $insertSQL = $conn->prepare($sql);
            $insertSQL->bindParam(':name', $name);
            $insertSQL->bindParam(':email', $email);
            $insertSQL->bindParam(':number', $number);
            $insertSQL->bindParam(':date', $date);
            $insertSQL->bindParam(':time', $time);

            if ($insertSQL->execute()) {
                echo "<script>alert('Values added successfully!'); window.location.href='dashboard.php';</script>";
            } else {
                echo "<script>alert('Error adding values. Please try again.'); window.history.back();</script>";
            }
        }
    }
?>
