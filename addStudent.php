<?php
include_once 'classes/register.php';
$re=new Register();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $register=$re->addRegister($_POST,$_FILES);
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

    <title>OOP Registration Page</title>
  </head>
  <body>
<br>
  <div class="container">
    <div class="row d-flex justify-content-center">
      
    <div class="col-md-6">
<div class="card shadow">
  <?php
  if (isset($resgister)) {
    ?>
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
  <strong><?= $resgister ?></strong> 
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
        <h1>Add Student </h1>
      </div>
      <div class="col-md-6">
        <a href="index.php" class="btn btn-info float-right">Show Student Info</a>
      </div>

    </div>
  </div>
  <div class="card-body">
    <form action="" method="POST" enctype="multipart/form-data">
      <label for="">Name</label>
      <input type="text" name="name" placeholder="Enter Your Name" class="form-control">

       <label for="">Email</label>
      <input type="email" name="email" placeholder="Enter Your Email" class="form-control">

       <label for="">Phone</label>
      <input type="number" name="phone" class="form-control" placeholder="Enter Your Phone">

       <label for="">photo</label>
      <input type="file" name="photo"  class="form-control">


       <label for="">Address</label>
       <textarea name="address" id="" class="form-control" ></textarea>
<br>
       <input type="submit" value="Register" class="btn btn-success form-control">
    </form>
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