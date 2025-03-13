<?php
include_once('config.php');

session_start();
$patient_id = $_SESSION['patient_id'];
$sql = 'SELECT * from appointments WHERE patient_id = :id';
$selectAppointments = $conn->prepare($sql);
?>