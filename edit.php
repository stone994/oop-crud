<?php
include_once 'classes/register.php';

$re = new Register();

// safe ID handling


if (isset($_GET['id'])) {
    $id = base64_decode($_GET['id']);
}



// handle form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $register = $re->updateStudent($_POST, $_FILES,$id);
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">

    <title>Update Student</title>
</head>

<body>
<br>

<div class="container">
    <div class="row d-flex justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">

                <?php if (isset($register)) { ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong><?= $register ?></strong>
                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                <?php } ?>

                <div class="card-header">
                    <div class="row">
                        <div class="col-md-6">
                            <h4>Update Student</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="index.php" class="btn btn-info btn-sm">Show Students</a>
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <?php
                    $getStd = $re->getStdById($id);

                    if ($getStd) {
                        while ($row = mysqli_fetch_assoc($getStd)) {
                    ?>

                    <form action="" method="POST" enctype="multipart/form-data">

                        <label>Name</label>
                        <input type="text" name="name" value="<?= $row['name'] ?>" class="form-control">

                        <label>Email</label>
                        <input type="email" name="email" value="<?= $row['email'] ?>" class="form-control">

                        <label>Phone</label>
                        <input type="text" name="phone" value="<?= $row['phone'] ?>" class="form-control">

                        <label>Photo</label>
                        <input type="file" name="photo" class="form-control">
                        <img src="<?= $row['photo'] ?>" class="img-thumbnail" style="width: 200px;" alt="">
                        <br>

                        <label>Address</label>
                        <textarea name="address"  class="form-control"><?= $row['address'] ?></textarea>

                        <br>

                        <input type="submit" value="Update Student" class="btn btn-success btn-block">

                    </form>

                    <?php
                        }
                    }
                    ?>

                </div>

            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>