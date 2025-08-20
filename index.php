<?php
include 'model.php';
$obj = new db();


// for insert

if(isset($_POST['submit'])){
    //print_r($_POST);
    $obj->insert($_POST);
}
//$data = $obj->displayrecord();
//print_r($data);

// for update
if(isset($_POST['update'])){
     //print_r($_POST);

    $obj->update($_POST);
}

// for delete
if(isset($_GET['delete'])){
    $delete = $_GET['delete'];
    $deleterecord = $obj->delete($delete);


    
}







?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD OPERATION BY OOPS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    .
</head>
<body>

<?php
     if(isset($_GET['msg']) AND ($_GET['msg'])=='ins'){
        echo '<div class="alert alert-success" role="alert">Record Inserted Successfully!</div>';
     }
     
     ?>

    <!-- DELETE MESSAGE -->

    <?php
     if(isset($_GET['msg']) AND ($_GET['msg'])=='del'){
        echo '<div class="alert alert-danger" role="alert">Record deleted Successfully!</div>';
     }
     
     ?>

    <h2 class="text-center text-info">CRUD BY OOPS</h2>
    <div class="container">

    <!-- UPDATE message -->
     <?php
     if(isset($_GET['msg']) AND ($_GET['msg'])=='upd'){
        echo '<div class="alert alert-primary" role="alert">Record Updated Successfully!</div>';
     }
     
     ?>
        <?php
        //for updation
        if(isset($_GET['edit'])){
            $edit = $_GET['edit'];
            $editrecord = $obj->editrecord($edit);
            //print_r($editrecord);
            ?>
            <!-- update record -->

    <form action="index.php" method="post" enctype="multipart/form-data">
    <div class="form-group">
            <label for="">IMAGE</label>
            <input type="file" name="img" placeholder="select image" class="form-control" value="image/<?php echo $editrecord['img'];?>" required>
            <!-- old image show for img tag -->
            <img width="120px" hight="100px" src="image/<?php echo $editrecord['img'];?>" alt="">   
        </div>
        <div class="form-group">
            <label for="">NAME</label>
            <input type="text" name="name" placeholder="enter your name" class="form-control" value="<?php echo $editrecord['name'];?>" required>   
        </div>

        <div class="form-group">
            <label for="">email</label>
            <input type="email" name="email" placeholder="enter your email" class="form-control" value="<?php echo $editrecord['email'];?>" required>   
        </div>
        <br>

        <div class="form-group">
            <input type="hidden" name="hid" value="<?php echo $editrecord['id'];?>">
            <input type="submit" name="update"  class="btn btn-info" value="Update" required>   
        </div>

    </form>

        <?php
        }else{
        ?>




    <form action="index.php" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label for="">IMAGE</label>
        <input type="file" name="img" placeholder="enter your name" class="form-control" value="" required>
           
    
    </div>

    <div class="form-group">
        <label for="">NAME</label>
        <input type="text" name="name" placeholder="enter your name" class="form-control" value="" required>   
    </div>

    <div class="form-group">
        <label for="">email</label>
        <input type="email" name="email" placeholder="enter your email" class="form-control" value="" required>   
    </div>
    <br>

    <div class="form-group">
        
        <input type="submit" name="submit"  class="btn btn-info" value="submit" required>   
    </div>



    </form>
    <?php }?>
    <br>
    <h4 class="text-center text-success">Display record</h4>
    <table class="table table-bordered">
        <tr class="bg-primary text-center">
            <th>s.no</th>
            <th>image</th>
            <th>name</th>
            <th>email</th>
            <th>Action</th>
        </tr>
        <?php
        $data = $obj->displayrecord();
        $sno = 1;
        foreach($data as $val){
            ?>
            <tr class="text-center">
                <td><?php echo $sno++; ?></td>
                <td><img width="150px" src="image/<?php echo $val['img'];?>"></td>
                <td><?php echo $val['name'];?></td>
                <td><?php echo $val['email'];?></td>
                <td>
                    <a href="index.php?edit=<?php echo $val['id'];?>" class="btn btn-primary">Edit</a>
                    <a href="index.php?delete=<?php echo $val['id'];?>" class="btn btn-danger">Delete</a>
                </td>
            </tr>

            <?Php
        }
        
        ?>
    </table>
    </div>

    
</body>
</html>