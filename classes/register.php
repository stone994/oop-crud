<?php
include_once 'lib/database.php';

class Register {
    public $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function addRegister($data, $file) {
        $name = $data['name'];
        $email = $data['email'];
        $phone = $data['phone'];
        $address = $data['address'];

        $permited = array('jpg', 'jpeg', 'png', 'gif');

        $file_name = $file['photo']['name'];
        $file_size = $file['photo']['size'];
        $file_temp = $file['photo']['tmp_name'];

        $div = explode('.', $file_name);
        $file_ext = strtolower(end($div));

        $unique_image = substr(md5(time()), 0, 10) . '.' . $file_ext;
        $upload_image = "upload/" . $unique_image;

        if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($file_name)) {
            return "fields must not be empty";
        }

        if ($file_size > 1048567) {
            return "file must be less than 1 MB";
        }

        if (in_array($file_ext, $permited) == false) {
            return "you can upload only " . implode(', ', $permited);
        }

        move_uploaded_file($file_temp, $upload_image);

        $query = "INSERT INTO tbl_register (name, email, phone, photo, address)
                  VALUES ('$name', '$email', '$phone', '$upload_image', '$address')";

        $result = $this->db->insert($query);

        return $result ? "register successful" : "register failed";
    }

    public function allStudent() {
        $query = "SELECT * FROM tbl_register ORDER BY id DESC";
        return $this->db->select($query);
    }

    public function getStdbyId($id) {
        $query = "SELECT * FROM tbl_register WHERE id='$id'";
        return $this->db->select($query);
    }

    public function updateStudent($data, $file, $id) {
        $name = $data['name'];
        $email = $data['email'];
        $phone = $data['phone'];
        $address = $data['address'];

        $permited = array('jpg', 'jpeg', 'png', 'gif');

        $file_name = $file['photo']['name'];

        if (!empty($file_name)) {

            $file_size = $file['photo']['size'];
            $file_temp = $file['photo']['tmp_name'];

            $div = explode('.', $file_name);
            $file_ext = strtolower(end($div));

            $unique_image = substr(md5(time()), 0, 10) . '.' . $file_ext;
            $upload_image = "upload/" . $unique_image;

            if ($file_size > 1048567) {
                return "file must be less than 1 MB";
            }

            if (in_array($file_ext, $permited) == false) {
                return "you can upload only " . implode(', ', $permited);
            } else {

                $img_query = "SELECT * FROM tbl_register WHERE id='$id'";
                $img_res = $this->db->select($img_query);

                if ($img_res) {
                    while ($row = mysqli_fetch_assoc($img_res)) {
                        $photo = $row['photo'];
                        unlink($photo);
                    }
                }

                move_uploaded_file($file_temp, $upload_image);

                $query = "UPDATE tbl_register 
                          SET name='$name',
                              email='$email',
                              phone='$phone',
                              photo='$upload_image',
                              address='$address'
                          WHERE id='$id'";
            }

        } else {

            $query = "UPDATE tbl_register 
                      SET name='$name',
                          email='$email',
                          phone='$phone',
                          address='$address'
                      WHERE id='$id'";
        }

        $result = $this->db->insert($query);

        return $result ? "update successful" : "update failed";
    }

public function delStudent($id){
$img_query = "SELECT * FROM tbl_register WHERE id='$id'";
                $img_res = $this->db->select($img_query);

                if ($img_res) {
                    while ($row = mysqli_fetch_assoc($img_res)) {
                        $photo = $row['photo'];
                        unlink($photo);
                    }
                }
                $del_query="DELETE FROM tbl_register WHERE id='$id'";
                $del=$this->db->delete($del_query);
                if ($del) {
                    $msg="student deld successfully";
                    return $msg;
                }else{
                    $msg="deld fail";
                    Return $msg;
                }
}}
?>