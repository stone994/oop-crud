<?php
include_once 'config/config.php';
class database{
    public $host=HOST;
    public $user=USER;
    public $password=PASSWORD;
    public $database=DATABASE;

    public $link;
    public $error;

public function __construct()
{
$this->dbconncet();
}
    public function dbconncet(){

    $this->link=mysqli_connect($this->host,$this->user,$this->password,$this->database);
    if ($this->link) {
        $this->error="database connect fail";
        return false;
    }
    
    }
    public function insert($query){
        $result=mysqli_query($this->link,$query)or die($this->link->error.__LINE__);
    if ($result) {
        return $result;
    }else{
        return false;
    }
    
        }

         public function select($query){
        $result=mysqli_query($this->link,$query)or die($this->link->error.__LINE__);
    if (mysqli_num_rows($result)>0) {
        return $result;
    }else{
        return false;
    }
    
        }
        public function update($query){
        $result=mysqli_query($this->link,$query)or die($this->link->error.__LINE__);
    if ($result) {
        return $result;
    }else{
        return false;
    }
    
        }
public function delete($query){
        $result=mysqli_query($this->link,$query)or die($this->link->error.__LINE__);
    if ($result) {
        return $result;
    }else{
        return false;
    }
    
        }

}


?>