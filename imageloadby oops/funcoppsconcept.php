<?php
include 'insertdata.php';
include 'taen.php';
define('success', tin::successalert('data insert successfully'));

$servername = "localhost";
$username = "root";
$password = "";
$database = "sms";

$con = mysqli_connect($servername,$username,$password,$database);
if($con){
    echo "connect";
}

if(isset($_POST['submit'])){
    //echo $_POST;die();
    define('addoredit', 1);
    $name = tin::getinput($_POST['name']);
    $email = tin::getinput($_POST['email']);
    $add = tin::getinput($_POST['add']);
    $mob = tin::getint($_POST['mob']);
    echo $name;
    $exist = null;
    $rn = tin::getinsertornot('addoredit',$exist);
    echo $rn;

    if($rn == 1){
        $insert = [$name,$email,$add,$mob];
        if(isset($con)){
            if(isset($insert)){
                if(count($insert)>0){
                    $employid = insertdata($con,$insert);
                    if($employid){
                        echo "success";
                    }else{
                        echo "error", mysqli_error($con);
                    }
                }else{
                    echo "invalid";
                }
            }else{
                echo "rong data";
            }
        }

    }


}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="" method="post" enctype="multipart/form-data">

        <div class="form-group">
            <label for="">NAME</label>
            <input type="text" name="name" placeholder="enter your name" class="form-control" value="" required>   
        </div><br>

        <div class="form-group">
            <label for="">email</label>
            <input type="email" name="email" placeholder="enter your email" class="form-control" value="" required>   
        </div><br>
        <div class="form-group">
            <label for="">Address</label>
            <input type="text" name="add" placeholder="enter your address" class="form-control" value="" required>
        </div>
        <br>
        <div class="form-group">
            <label for="">Mobile</label>
            <input type="text" name="mob" placeholder="enter your nuber" class="form-control" value="" required>
        </div><br>

        <div class="form-group">
            <input type="hidden" name="hid" value="#">
            <input type="submit" name="submit"  class="btn btn-info" value="submit" required>   
        </div>

    </form>

</body>
</html>