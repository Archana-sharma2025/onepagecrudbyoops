
<?php
define('host','localhost');
define('name','root');
define('password','');
define('db','sms');
$conn = mysqli_connect('localhost','root','','sms');
if($conn){
 echo "ok";
}

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $city = $_POST['city'];
   
   
    $query = "INSERT INTO user(name,email,city) VALUE ('$name','$email','$city')";
    $run = mysqli_query($conn,$query);
    if($run){
        echo "data inserted successfully";
    }

    }



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload Example</title>
</head>
<body>
    <!-- Form to upload the image -->
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="">name:</label>
        <input type="text" name="name" id="" required>
        <label for="">email:</label>
        <input type="email" name="email" id="" required>
        <label for="">city:</label>
        <input type="text" name="city" id="" required>
        <button type="submit" name="submit">submit</button>
    </form>
</body>
</html>
