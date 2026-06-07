<?php
include_once 'classes/register.php';
$re=new Register();
if (isset($_GET['delStd'])) {
  $id=base64_decode($_GET['delStd']);
  $delStudent=$re->delStudent($id);
}

?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <title>All Student </title>
  </head>
  <body>
<br>
  <div class="container">
    <div class="row d-flex justify-content-center">
      
    <div class="col-md-12">
<div class="card shadow">
 <?php
  if (isset($delStudent)) {
    ?>
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong><?= $delStudent ?></strong> 
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
    <?php
  }
  ?>
  <div class="card-header">
    <div class="row">
      <div class="col-md-6">
        <h1>All Student Info</h1>
      </div>
      <div class="col-md-6">
        <a href="addStudent.php" class="btn btn-info float-right">Add Student</a>
      </div>

    </div>
  </div>
  <div class="card-body">
   <table class="table table-bordered">
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Photo</th>
      <th>Address</th>
      <th>Edit</th>
      <th>Delete</th>

    </tr>
    <?php
    $allStd=$re->allStudent();
    if ($allStd) {
      while ($row=mysqli_fetch_assoc($allStd)) {
        # code...
     
    ?>
    <tr>
      <td><?= $row['name'] ?></td>
      <td><?= $row['email'] ?></td>
      <td><?= $row['phone'] ?></td>
      <td><img style="width:100px;" src="<?= $row['photo'] ?>" alt="" class="img-fluid"></td>
      <td><?= $row['address'] ?></td>
      <td><a href="edit.php?id=<?= base64_encode($row['id']) ?>" class="btn btn-sm btn-warning" class="btn btn-sm btn-warning">Edit</a></td>
      <td><a href="index.php?delStd=<?= base64_encode($row['id']) ?>" onclick="return confirm('are you sure to deld') " class="btn btn-sm btn-danger">Delete</a></td>

    </tr>
    <?php
    
     }
    }?>
   </table>
  </div>
</div>
    </div>
  </div>
  </div>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.3/dist/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
  </body>
</html>