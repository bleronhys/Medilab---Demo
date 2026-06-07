<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Patient Account | Medilab</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, rgba(15, 111, 201, 0.95), rgba(21, 149, 183, 0.92)), url("assets/img/hero-bg.jpg") center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 24px;
            font-family: Arial, Helvetica, sans-serif;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.98);
            padding: 34px;
            border-radius: 8px;
            box-shadow: 0 24px 70px rgba(13, 43, 73, 0.28);
            width: 100%;
            max-width: 460px;
            color: #17324d;
        }
        .form-container h2 {
            text-align: center;
            margin-bottom: 8px;
            font-weight: 800;
        }
        .form-container .intro {
            text-align: center;
            color: #617487;
            margin-bottom: 24px;
        }
        .form-control {
            min-height: 46px;
            border: 1px solid #d8e4ee;
            border-radius: 8px;
            color: #17324d;
        }
        .form-control::placeholder {
            color: #8a9aaa;
        }
        .form-control:focus {
            border-color: #0f6fc9;
            box-shadow: 0 0 0 4px rgba(15, 111, 201, 0.12);
        }
        .btn-custom {
            background-image: linear-gradient(to right, #0f6fc9, #1595b7);
            color: white;
            border: none;
            border-radius: 8px;
            min-height: 46px;
            font-weight: 700;
        }
        .btn-custom:hover {
            opacity: 0.9;
        }
        a {
            color: #0f6fc9;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Create an account</h2>
    <p class="intro">Register as a patient to request care and access your visit history.</p>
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
            <label class="form-check-label" for="terms">I agree to the <a href="#">Terms of Service</a></label>
        </div>
        <button class="btn btn-custom w-100 " type="submit" name="submit">Sign up</button>
    </form>
    <p class="text-center mt-3 mb-0">Already have an account? <a href="loginPatient.php">Login here</a></p>
</div>


<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
