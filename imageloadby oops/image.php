<?php
//error_reporting(0);
$con = mysqli_connect("localhost","root","","sms");
if($con){
    echo "ok";
}


//$folder = "picture/";
//see for temprary name
//print_r($_FILES["img"]);

// this is first way


// if(isset($_POST['submit'])){
//  $name = $_POST['name'];
// $filename = $_FILES["img"]["name"];
// $temfile = $_FILES["img"]["tmp_name"];
// $folder = "picture/".$filename;
// //echo $folder;
//  move_uploaded_file($temfile,$folder);
// //echo "<img src='$folder' hight='100px' width='100px'>";
// $sql = "INSERT INTO image(img,name) VALUE ('$folder','$name')";
// $run = mysqli_query($con,$sql);
// if($run){
//     echo "inserted";
// }


// }

//second way 

if(isset($_POST['submit'])){
     $name = $_POST['name'];
    // $imagename = $_FILES['img']['tmp_name'];
    // $filename = $_FILES['img']['name'];
    // $explode = explode(".",$filename);
    // $round = round(microtime(true)).'-'. end($explode);
    // $locat = "picture/".$round;
    // move_uploaded_file($imagename,$locat);
    // //echo $locat;
    // $sql = "INSERT INTO image(name,img) value ('$name','$round')";
    // $run = mysqli_query($con,$sql);
    // if($run){
    //     echo "insert";
    // }
    $tmpfilename = $_FILES['img']['tmp_name'];
    $filename = $_FILES['img']['name'];
    $folder = explode(".",$filename);
    $newfile = round(microtime(true)).'.'. end($folder);
    $path = "picture/".$newfile;
    move_uploaded_file($tmpfilename,$path);
    $sql = "INSERT INTO image(name,img) value ('$name','$newfile')";
    $r = mysqli_query($con,$sql);
    if($r){
        echo "insert";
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
    <form action="" method="POST" enctype="multipart/form-data">
    <label for="">fname</label>
    <input type="text" name="name" value="">
    <label for="">image</label>
    <input type="file" name="img" value="">
    <button type="submit" name = "submit">submit</button>
    </form>

    <table border="1">
        <tr>
            <th>Image</th>
            <th>Name</th>
          
        </tr>
        <?php
            $s = "SELECT * FROM image";
            $f = mysqli_query($con,$s);
            $i = 1;
           
                while($row=mysqli_fetch_assoc($f)){

            ?>
        <tr>
            <td><?php echo $i++?></td>
            <td><?php echo $row['name']?></td>
            <td><img width="30%" src="picture/<?php echo $row['img']?>"></td>
        </tr>
        <?php }?>

    </table>
</body>
</html>