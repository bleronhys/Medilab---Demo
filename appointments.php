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
            exit();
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
                echo "<script>alert('Values added successfully!'); window.location.href='index1.php';</script>";
                exit();
            } else {
                echo "<script>alert('Error adding values. Please try again.'); window.history.back();</script>";
                exit();
            }
        }
    }

    if($_SESSION['admin'] == "false"){
        header("Location: index1.php");
    }
?>
