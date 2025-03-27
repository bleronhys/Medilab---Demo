<?php include("header.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to right, #1977cc, #3083d4, #4290dc, #529ce4, #62a9ec);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background: #2c2c2c;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 400px;
            color: white;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .form-control {
            background: #3c3c3c;
            border: none;
            color: white;
        }
        .form-control::placeholder {
            color: #bbb;
        }
        .btn-custom {
            background-image: linear-gradient(to right, #1977cc, #3083d4, #4290dc, #529ce4, #62a9ec);
            color: black;
            border: none;
        }
        .btn-custom:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>CREATE AN ACCOUNT</h2>
    <form action="add.php" method="POST">
        <div class="mb-3">
        <input type="text" class="form-control mb-3" id="inputName" placeholder="Name" name="name" required>
        </div>
        <div class="mb-3">
        <input type="text" class="form-control mb-3" id="inputLastname" placeholder="Lastname" name="lastname" required>
        </div>
        <div class="mb-3">
        <input type="text" class="form-control mb-3" id="inputUsername" placeholder="Username" name="username" required>
        </div>
        <div class="mb-3">
        <input type="text" class="form-control mb-3" id="inputDiagnosis" placeholder="Diagnosis" name="diagnosis" required>
        </div>
        <div class="mb-3">
        <input type="password" class="form-control mb-3" id="inputPassword" placeholder="Password" name="password">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="terms">
            <label class="form-check-label" for="terms">I agree to the <a href="#" class="text-info">Terms of Service</a></label>
        </div>
        <button class="btn btn-custom w-100 " type="submit" name="submit">Sign up</button>
    </form>
    <p class="text-center mt-3">Already have an account? <a href="loginPatient.php" class="text-info">Login here</a></p>
</div>



<?php include("footer.php"); ?>
