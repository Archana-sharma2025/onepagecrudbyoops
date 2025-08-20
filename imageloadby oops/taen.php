<?php
session_start();


class tin{
    public static $tbl = 'emp';
    public static function valid_url_ornot($url){
        $url = trim($url);
        return $url;
    }
    public static function getinput($i){
        $i = addslashes(trim($i));
        return $i; 

    }
    public static function getint($i){
        $i = trim($i);
        return $i;
    }
    public static function getinsertornot($addoredit,$exist){
        $addoredit == 1 && $exist == 0?define('insert', 1):define('insert','');
        return insert;
    }
    public static function successalert($a){
        $a = trim($a);
        $r = "<script>alert('$a');</script>";
    }


}
$tin = new tin();
?>