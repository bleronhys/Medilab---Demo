<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<style>
    /* General Styles */
body {
    margin: 0;
    padding: 0;
    background-color: #1977CC;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Background Box (Hidden on Mobile) */
#box {
    height: 200px;
    width: 80%;
    max-width: 1000px;
    border: 4px white solid;
    border-radius: 5px;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

/* Main Container */
#main {
    height: 400px;
    width: 90%;
    max-width: 450px;
    background-color: white;
    border-radius: 5px;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    z-index: 99;
}

/* Forms (Login & Signup) */
#loginform, #signupform {
    position: absolute;
    width: 25%;
    max-width: 350px;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    z-index: 999;
}

#signupform {
    visibility: hidden;
}

/* Headings */
#loginform h1, #signupform h1 {
    font-family: Arial, sans-serif;
    font-size: 25px;
    color: #1977CC;
}

/* Input Fields */
#loginform input, #signupform input {
    height: 40px;
    width: 100%;
    max-width: 300px;
    border: none;
    outline: none;
    border-bottom: 1px solid black;
    margin: 5px 0;
}

/* Buttons */
#loginform button, #signupform button {
    height: 35px;
    width: 130px;
    background-color: #1977CC;
    font-family: monospace;
    font-size: 16px;
    color: white;
    border: none;
    outline: none;
    border-radius: 5px;
    margin-top: 30px;
    cursor: pointer;
    transition:all 0.3s ease-in-out;
}

#loginform button:hover, #signupform button:hover {
    background-color: #EEEEEE;
    color: #2d2d2d;
    border: 1px solid black;
}

/* Login & Signup Toggle Buttons */
#login_btn, #signup_btn {
    height: 35px;
    width: 120px;
    background-color: transparent;
    color: white;
    border: 1px solid white;
    border-radius: 5px;
    outline: none;
    cursor: pointer;
    transition: all 0.5s;
    position: absolute;
    bottom: -50px;
}

#signup_btn {
    left: 20%;
}

#login_btn {
    right: 20%;
}

#login_btn:hover, #signup_btn:hover {
    background-color: white;
    color: #2d2d2d;
}

/* Messages */
#login_msg, #signup_msg {
    font-family: Arial, sans-serif;
    font-size: 20px;
    color: white;
    position: absolute;
    top: 20%;
    text-align: center;
    width: 100%;
}

#signup_msg {
    left: auto;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    #box {
        width: 100%;
        height: auto;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #main {
        width: 100%;
        max-width: 400px;
        height: auto;
        padding: 20px;
        position: static; /* Remove absolute positioning */
        transform: none; /* Reset transform */
    }

    #loginform, #signupform {
        width: 100%;
        max-width: 100%;
        padding: 15px;
        position: static;
        transform: none;
    }

    #loginform input, #signupform input {
        width: 100%;
        max-width: 100%;
        height: 40px;
        border: 1px solid black;
        margin: 5px 0;
        padding: 10px;
    }

    #login_btn, #signup_btn {
        width: 120px;
        font-size: 14px;
        margin-top: 15px;
        position: relative; /* Fix button positioning */
    }

    #login_msg, #signup_msg {
        font-size: 18px;
        text-align: center;
    }
}

@media screen and (max-width: 480px) {
    #box {
        width: 95%;
        padding: 10px;
        background-color:#fff;
    }

    #main {
        display:none;
    }

    #loginform input, #signupform input {
        font-size: 14px;
    }

    #login_btn, #signup_btn {
        width: 100%;
        font-size: 14px;
    }

    #login_msg, #signup_msg {
        font-size: 16px;
    }
}

/* Login Link */
#loginLink {
    text-decoration: none;
    color: #1977CC;
    transition: all 0.3s ease-in-out;
    display: block;
    margin-top: 10px;
}

#loginLink:hover {
    opacity: 0.5;
}


    </style>
</head>
<body>
    <div id="box">
                <div id="main"></div>

                    <div id="loginform">
                        <form action="loginLogicPatient.php" method="POST">
                            <h1>LOGIN</h1>
                            <input type="text" class="form-control mb-3" id="inputUsername" placeholder="Username" name="username"/><br>
                            <input type="password" class="form-control mb-3" id="inputPassword" placeholder="Password" name="password"/><br>
                            <button class="btn btn-success btn-lg" type="submit" name="submit">Login</button> <br>
                            <a href="register.php" id="loginLink">Have an account?Login here</a>                          
                        </form>   
                    </div>

        </div>

  
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function(){
    $("#signup_btn").click(function(){
      $("#main").stop().animate({left:"22.5%"},400)
                 .animate({left:"30%"},500);
      
      $("#loginform").css("visibility","hidden").stop().animate({left:"25%"},400);

      $("#signupform").css("visibility","visible").stop().animate({left:"17%"},400)
                     .animate({left:"30%"},500);
    });

    $("#login_btn").click(function(){
      $("#main").stop().animate({left:"77.5%"},400)
                 .animate({left:"70%"},500);

      $("#signupform").css("visibility","hidden").stop().animate({left:"75%"},400);

      $("#loginform").css("visibility", "visible").stop().animate({left:"83.5%"},400)
                     .animate({left:"70%"},500);
    });
  });
</script>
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
   
   
    <?php include("footer.php"); ?>
