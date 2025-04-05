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

?>

<?php include('dashboardHeader2.php');?>
<div class="container-fluid">
        <div class="row mt-4 pt-4">
            <?php include_once("sidebar.php"); ?>
            <main role="main" class="col-12 col-md-10 ml-sm-auto px-4 mt-4">
                <h1 class="h2">Dashboard</h1>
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
<!--     
    <table class="table">
               <thead class="table-light">
                  <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>Lastname</th>
                     <th>Username</th>
                     <th>Diagnosis</th>
                     <th>Actions</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach($users as $user){ ?>
                     <tr>
                        <td><?php echo $user['id'];?></td>
                        <td><?php echo $user['name'];?></td>
                        <td><?php echo $user['lastname'];?></td>
                        <td><?php echo $user['username'];?></td>
                        <td><?php echo $user['diagnosis'];?></td>
                        <td><?php echo "
                        <a class='btn btn-danger' href='delete.php?id=$user[id]'> Delete </a> 
                        <a class='btn btn-primary' href='edit.php?id=$user[id]'> Edit </a>"
                        ?>
                        </td>
                     </tr>
                     <?php } ?>
               </tbody>
            </table> -->
<?php include('footer.php')?>


