    <?php include("header.php"); ?>

    <div class="container">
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
    </div>
   
    <?php include("footer.php"); ?>
