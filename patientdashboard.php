<?php

include_once('config.php');

if(empty($_SESSION['username'])){
    header("Location: login.php");
}

$sql = "SELECT * FROM patients";
$prep = $conn->prepare($sql);
$prep->execute();
$users = $prep->fetchAll();


include("dashboardHeader.php");
?>

<div class="container-fluid">
      <div class="row mt-4 pt-4">
         <div class="col-2 bg-light sidebar">
            <nav class="sidebar-sticky">
               <ul class="nav flex-column">
               <li class="nav-item">
                     <a href="dashboard.php" class="nav-link active text-dark"><i class="fa-solid fa-house"></i> Dashboard</a>
                  </li>
                  <li class="nav-item">
                     <a href="doctorDashboard.php" class="nav-link active text-dark"><i class="fa-solid fa-shop"></i> Appointments </a>
                  </li>
                  <li class="nav-item">
                     <a href="patientDashboard.php" class="nav-link active text-dark"><i class="fa-solid fa-shop"></i> Patients</a>
                  </li>
               </ul>
            </div>
         </nav>

         <main role="main" class="col-10 ml-sm-auto px-4">
            <h1 class="h2">Patients</h1>
            <a href="addPatient.php" class="btn btn-primary my-3">
               <i class="fa-solid fa-plus"></i>Add Patient
            </a>
            <table class="table">
               <thead class="table-light">
                  <tr>
                     <th>Id</th>
                     <th>Name</th>
                     <th>LastName</th>
                     <th>Username</th>
                     <th>Diagnosis</th>
                     <!-- <th>Action</th> -->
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
                        <!-- <td><?php echo "
                        <a class='btn btn-danger' href='delete.php?id=$user[id]'> Delete </a> 
                        <a class='btn btn-primary' href='edit.php?id=$user[id]'> Edit </a>"
                        ?>
                        </td> -->
                     </tr>
                     <?php } ?>
               </tbody>
            </table>
         </main>


      </div>
    </div>

<?php include("footer.php")?>