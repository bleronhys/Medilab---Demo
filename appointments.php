<?php

include_once("config.php");

if(empty($_SESSION['username'])){
   header("Location: login.php");
}

?>
<?php
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    if (!empty($name) && !empty($email) && !empty($date) && !empty($time)) {
        $sql = "INSERT INTO appointments (name, email, date, time) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $date, $time]);
    }
}

// Fetch all appointments
$sql = "SELECT * FROM appointments ORDER BY date, time";
$appointments = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
