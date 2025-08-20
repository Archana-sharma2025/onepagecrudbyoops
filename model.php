<?php
//conection to database

class db{
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "form";

    function __construct(){
        $this->conn = new mysqli($this->servername,$this->username,$this->password,$this->dbname);
        if($this->conn){
            return $this->conn;

        }else{
            echo 'connected failed';
        }

    }
    //function define forinsert record
    public function insert($_post){
        //echo 'call';
       
        $tmpfile = $_FILES['img']['tmp_name'];
        $filename = $_FILES['img']['name'];
        $folder = explode(".",$filename);
       
        $newfile = 'SB-'.round(microtime(true)).'.'. end($folder);
        $path = "image/".$newfile;
        move_uploaded_file($tmpfile,$path);
        
        $name = $_POST['name'];
        $email = $_POST['email'];
 

        $sql = "INSERT INTO user (img,name,email) VALUE('$newfile','$name','$email')";
        $result = $this->conn->query($sql);
        if($result){
            header('location:index.php?msg=ins');
        }else{
            echo "Error".$sql."<br>" .$this->conn->error;
        }

    }//insert function close
    public function displayrecord(){
        $sql = "SELECT * FROM user";
        $result = $this->conn->query($sql);
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $data[] = $row;
            } //close while
            return $data;

        }   //close if
    }  //close displayrecord function

    public function editrecord($edit){
        $sql = "SELECT * FROM user WHERE id = '$edit'";
        $result = $this->conn->query($sql);
        if($result->num_rows == 1){
            $row = $result->fetch_assoc();
            return $row;
        }

    } //close record 
    
    //for delete
    public function delete($delete){
        $sql  = "DELETE FROM user WHERE id = '$delete'";
        $result = $this->conn->query($sql);
        if($result){
            header('location:index.php?msg=del');
        }else{
            echo "Error".$sql. "<br>" .$this->conn->error;
        }
    }




    public function update($_post){
        $name = $_POST['name'];
       
        $email = $_POST['email'];
        $update = $_POST['hid'];
        $image = $_FILES['img']['name'];
        if($image){
            
            $tmpfile = $_FILES['img']['tmp_name'];
            $tmp = explode(".",$image);
            
            $newfile = 'SB-'.round(microtime(true)).'.'.end($tmp);
            $path = "image/".$newfile;
            move_uploaded_file($tmpfile,$path);
        
        $sql = "UPDATE user SET img = '$newfile',name ='$name',email = '$email' where id = '$update'";

        $result = $this->conn->query($sql);
        
        if($result){
            header('location:index.php?msg=upd');
        }else{
            echo "Error".$sql."<br>" .$this->conn->error;
        }
    }
}

}
//$obj = new db();


?>