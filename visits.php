<?php

include_once('config.php');

$id = $_GET['id'];

if(empty($_SESSION['username'])){
    header("Location: login.php");
}

$sql = "SELECT CONCAT(name,' ' ,lastname) AS fullname FROM patients WHERE id = :id";
$prep = $conn->prepare($sql);
$prep->bindParam(":id", $id);
$prep->execute();
$patient = $prep->fetch();

$sql = "SELECT v.*, p.name, p.lastname FROM visits v LEFT JOIN patients p ON p.id = v.patient_id WHERE v.patient_id = :id";
$prep = $conn->prepare($sql);
$prep->bindParam(":id", $id);
$prep->execute();
$visits = $prep->fetchAll();

echo json_encode($visits);


include("dashboardHeader2.php");
?>

<div class="container-fluid">
      <div class="row">
      <?php include_once("sidebar.php"); ?>
      
         <main role="main" class="col-10 ml-sm-auto px-4 mt-4">
            <h1 class="h2">Visits for <?php echo $patient['fullname']?></h1>
            <table class="table">
               <thead class="table-light">
                  <tr>
                     <th>Name</th>
                     <th>LastName</th>
                     <th>Anamnesis</th>
                     <th>Diagnosis</th>
                     <th>Treatment</th>
                     <th>Visit Date</th>
                     <!-- <th>Action</th> -->
                  </tr>
               </thead>
               <tbody>
                  <?php foreach($visits as $visit){ ?>
                     <tr>
                        <td><?php echo $visit['name'];?></td>
                        <td><?php echo $visit['lastname'];?></td>
                        <td><?php echo $visit['anamnesis'];?></td>
                        <td><?php echo $visit['diagnosis'];?></td>
                        <td><?php echo $visit['treatment'];?></td>
                        <td><?php echo $visit['visitdate'];?></td>
                     </tr>
                     <?php } ?>
               </tbody>
            </table>
         </main>


      </div>
    </div>

<?php include("footer.php")?>