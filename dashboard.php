<?php

include_once("config.php");

if(empty($_SESSION['username'])){
   header("Location: login.php");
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
         
         <main role="main" class="col-10 ml-sm-auto px-4 mt-4">
            <h1 class="h2">Dashboard</h1>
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
            </table>
         </main>


      </div>
    </div>
<?php include('footer.php')?>


