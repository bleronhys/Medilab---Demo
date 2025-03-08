<?php
// Include database connection (make sure to configure it)
include_once("config.php");

// Assuming the user ID is passed dynamically (e.g., from a session or a query string)
$user_id = 1; // Example user ID, replace this with dynamic logic based on your application

// SQL query to get visit data for the specific user
$sql = "SELECT visitdate, anamnesis, diagnosis, treatment FROM visits WHERE user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':user_id', $user_id);
$stmt->execute();

// Fetch the data
$visits = $stmt->fetchAll(PDO::FETCH_ASSOC);

include("dashboardHeader2.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Visit Data</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom styling for the card */
        .visit-card {
            margin: 20px 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .visit-card .card-header {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .visit-card .card-body {
            font-size: 14px;
        }
        .visit-card .date {
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">User Visit Data</h1>

        <!-- Display the visits if available -->
        <?php if ($visits): ?>
            <?php foreach ($visits as $visit): ?>
                <div class="card visit-card">
                    <div class="card-header">
                        Visit Details
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Visit Information</h5>
                        <p class="date">Visit Date: <?php echo date('d.m.Y', strtotime($visit['visitdate'])); ?></p>
                        <p><strong>Anamnesis:</strong> <?php echo htmlspecialchars($visit['anamnesis']); ?></p>
                        <p><strong>Diagnosis:</strong> <?php echo htmlspecialchars($visit['diagnosis']); ?></p>
                        <p><strong>Treatment:</strong> <?php echo htmlspecialchars($visit['treatment']); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No visit data found for this user.</p>
        <?php endif; ?>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
