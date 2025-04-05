<?php

include_once("config.php");

if(empty($_SESSION['username'])){
   header("Location: login.php");
}

    if($_SESSION['admin'] == "false"){
        header("Location: index1.php");
    }

$sql = "SELECT * FROM patients";
$prep = $conn->prepare($sql);
$prep->execute();
$users = $prep->fetchAll();

$searchTerm = isset($_POST['search']) ? $_POST['search'] : '';


$sql = "SELECT * FROM patients WHERE name LIKE :searchTerm OR lastname LIKE :searchTerm";
$prep = $conn->prepare($sql);
$prep->execute([':searchTerm' => '%' . $searchTerm . '%']);
$users = $prep->fetchAll();
?>

<?php include('dashboardHeader2.php');?>
<div class="container-fluid">
        <div class="row mt-4 pt-4">
            <?php include_once("sidebar.php"); ?>
            <main role="main" class="col-12 col-md-10 ml-sm-auto px-4 mt-4">
                <h1 class="h2">Dashboard</h1>
                    <!-- Search Bar Form -->
            <form method="POST" action="">
                <div class="form-group col-12 col-md-10 d-flex mb-4">
                 <input type="text" class="form-control me-3" name="search" placeholder="Search by name" value="<?php echo htmlspecialchars($searchTerm); ?>">
                 <button type="submit" class="btn btn-primary ">Search</button>
                </div>
                
            </form>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach($users as $user){ ?>
                        <div class="col">
                            <div class="card p-4 shadow-sm h-100">
                                <h5 class="card-title text-center"><?php echo $user['name']. ' ' . $user['lastname'] ;?></h5>
                                <p class="card-text"><strong>ID:</strong> <?php echo $user['id'];?></p>
                                <p class="card-text"><strong>Username:</strong> <?php echo $user['username'];?></p>
                                <p class="card-text"><strong>Diagnosis:</strong> <?php echo $user['diagnosis'];?></p>
                                <div class="d-flex justify-content-between mt-3">
                                    <a class='btn btn-danger' href='delete.php?id=<?php echo $user['id']; ?>'>Delete</a>
                                    <a class='btn btn-primary' href='edit.php?id=<?php echo $user['id']; ?>'>Edit</a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </main>
        </div>
    </div>
<?php include('footer.php')?>


