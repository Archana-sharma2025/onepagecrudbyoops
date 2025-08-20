<?php
//there are three coading given here and all coading proper work but you can run the coad one by one.do the commentin the coad and run one by one because this coad working for api integrate like image intigrate(download) by a coading and google api integrate and a website integrate or hit.
 


// simple api integrate or hitt for google api
// $ch=curl_init();
// curl_setopt($ch,CURLOPT_URL,"https://www.google.com/");
// curl_exec($ch);
// curl_close($ch);


// simple api integrate or hitt for website
$ch=curl_init();
curl_setopt($ch,CURLOPT_URL,"https://sdprojects.co.in/curl/index.php?name=archana");
curl_exec($ch);
curl_close($ch);



// image integrate or hit by api

// $url="https://media.istockphoto.com/id/517188688/photo/mountain-landscape.jpg?s=612x612&w=0&k=20&c=A63koPKaCyIwQWOTFBRWXj_PwCrR4cEoOw2S9Q7yVl8=";
// $image="image.jpg";
// $fimage=fopen($image,'w+');
// $ch=curl_init($url);
// curl_setopt($ch,CURLOPT_FILE,$fimage);
// curl_exec($ch);
// curl_close($ch);
// fclose($fimage);



?>