<?php
//session_start();
class dataops{
    public static $tbl = 'emp';

    public static function getint($i){
        $i = trim($i);
        $i = (int)$i;
        return $i;
    }
    public static function insertdata($con,$insert){ $i = $insert;
        $name   =   $i[0];
        $email  =   $i[1];
        $add    =   $i[2];
        $mob    =   $i[3];
        $table = static::$tbl;
        $field = '`name`,`email`,`add`,`mob`';
        $row = "'$name', '$email', '$add', '$mob'";
        $q = "INSERT INTO `$table` ($field) VALUES ($row)";
        $run = mysqli_query($con, $q);
        $$lastin = mysqli_query_id($con);
        $lastin<1?$lastin=0:'';
        return $lastin;





    }
   
}
$obj = new dataops();



?>