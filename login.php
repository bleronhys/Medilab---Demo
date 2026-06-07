<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Login | Medilab</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
      <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">


<style>
/* * * * * General CSS * * * * */
*,
*::before,
*::after {
  box-sizing: border-box;
}

body {
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  font-size: 16px;
  font-weight: 400;
  color: #666666;
  background: linear-gradient(135deg, #eef7ff, #ffffff);
}

.wrapper {
  margin: 0 auto;
  width: 100%;
  max-width: 1140px;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
}

.container {
  position: relative;
  width: 100%;
  max-width: 600px;
  height: auto;
  display: flex;
  background: #ffffff;
  border-radius: 8px;
  box-shadow: 0 24px 70px rgba(13, 43, 73, 0.18);
  overflow: hidden;
}

.credit {
  position: relative;
  margin: 25px auto 0 auto;
  width: 100%;
  text-align: center;
  color: #666666;
  font-size: 16px;
  font-weight: 400;
}

.credit a {
  color: #222222;
  font-size: 16px;
  font-weight: 600;
}

.col-left,
.col-right {
  padding: 30px;
  display: flex;
}

.col-left {
  width: 60%;
  -webkit-clip-path: polygon(0 0, 0% 100%, 100% 0);
  clip-path: polygon(0 0, 0% 100%, 100% 0);
  background: linear-gradient(145deg, #0f6fc9, #1595b7);
}

.col-right {
  padding: 60px 30px;
  width: 50%;
  margin-left: -10%;
}

@media(max-width: 575.98px) {
  .container {
    flex-direction: column;
  }

  .col-left,
  .col-right {
    width: 100%;
    margin: 0;
    -webkit-clip-path: none;
    clip-path: none;
  }

  .col-right {
    padding: 30px;
  }
}

.login-text {
  position: relative;
  width: 100%;
  color: #ffffff;
}

.login-text h2 {
  margin: 0 0 15px 0;
  font-size: 30px;
  font-weight: 700;
}

.login-text p {
  margin: 0 0 20px 0;
  font-size: 16px;
  font-weight: 500;
  line-height: 22px;
}

.login-text .btn {
  display: inline-block;
  padding: 7px 20px;
  font-size: 16px;
  letter-spacing: 1px;
  text-decoration: none;
  border-radius: 8px;
  color: #ffffff;
  outline: none;
  border: 1px solid #ffffff;
  box-shadow: inset 0 0 0 0 #ffffff;
  transition: .3s;
  -webkit-transition: .3s;
}

.login-text .btn:hover {
  color: #1977CC;
  box-shadow: inset 150px 0 0 0 #ffffff;
}

.login-form {
  position: relative;
  width: 100%;
}

.login-form h2 {
  margin: 0 0 15px 0;
  font-size: 22px;
  font-weight: 700;
}

.login-form p {
  margin: 0 0 10px 0;
  text-align: left;
  color: #666666;
  font-size: 15px;
}

.login-form p:last-child {
  margin: 0;
  padding-top: 3px;
}

.login-form p a {
  color: #1977CC;
  font-size: 14px;
  text-decoration: none;
}

.login-form label {
  display: block;
  width: 100%;
  margin-bottom: 2px;
  letter-spacing: .5px;
}

.login-form p:last-child label {
  width: 60%;
  float: left;
}

.login-form label span {
  color: #ff574e;
  padding-left: 2px;
}

.login-form input {
  display: block;
  width: 100%;
  height: 35px;
  padding: 0 10px;
  outline: none;
  border: 1px solid #cccccc;
  border-radius: 8px;
}

.login-form input:focus {
  border-color: #ff574e;
}

.login-form button,
.login-form input[type=submit] {
  display: inline-block;
  width: 100%;
  margin-top: 5px;
  color: #1977CC;
  font-size: 16px;
  letter-spacing: 1px;
  cursor: pointer;
  background: transparent;
  border: 1px solid #1977CC;
  border-radius: 8px;
  box-shadow: inset 0 0 0 0 #1977CC;
  transition: .3s;
  -webkit-transition: .3s;
}

.login-form button:hover,
.login-form input[type=submit]:hover {
  color: #ffffff;
  box-shadow: inset 250px 0 0 0 #1977CC;
}


    </style>
</head>
<body>


<form action="loginLogic.php" method="POST">
    <div class="container mt-lg-5">
        <div class="col-left">
        <div class="login-text">
            <h2>Welcome to Medilab <i class=" fa-solid fa-user-doctor"></i></h2>
            <p>Access appointments, patient records, and clinic workflows from your dashboard.</p>
        </div>
        </div>
        <div class="col-right">
        <div class="login-form">
            <h2>Login</h2>
            <p>
                <label>Username or email address<span>*</span></label>
                <input type="text" class="form-control mb-3" id="inputUsername" placeholder="Username" name="username"/><br>
            </p>
            <p>
                <label>Password<span>*</span></label>
                <input type="password" class="form-control mb-3" id="inputPassword" placeholder="Password" name="password"/><br>
            </p>
            <p>
            <button class="btn btn-success btn-lg" type="submit" name="submit">Login</button>
            </p>
            <p>
                <a href="index.php">Return to homepage</a>
            </p>
        </div>
        </div>
    </div>
    </div>
</form>

<script src="JQUERY%20Main.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>    

</body>
</html>

    <!-- <div class="container">
        <div class="row">
            <div class= "col-lg-4 col-12 offset-lg-4 offset-0 d-flex align-items-center vh-100">
                <form action="loginLogic.php" class="shadow p-5 rounded border" method="POST">
                    <h1 class="mb-3">Log in Doctor</h1>
                    <input type="text" class="form-control mb-3" id="inputUsername" placeholder="Username" name="username">
                    <input type="password" class="form-control mb-3" id="inputPassword" placeholder="Password" name="password">
                    <button class="btn btn-success btn-lg" type="submit" name="submit">Log in</button>
                    <small>Don't have an account? <a href="docregister.php">Sing up</a></small>
                </form>
            </div>
        </div>
    </div> -->
   
   
    <!-- <?php include("footer.php"); ?> -->
