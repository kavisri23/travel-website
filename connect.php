<?php 
$username = filter_input(INPUT_POST,"username");
$date = filter_input(INPUT_POST,'date');
$count = filter_input(INPUT_POST,'count');
$email = filter_input(INPUT_POST,'email');
$phone = filter_input(INPUT_POST,'phone');
$td = filter_input(INPUT_POST,'td');
$cd = filter_input(INPUT_POST,'cd');
$host = "localhost";
$dbusername="";
$dbdate="";
$dbcount="";
$dbemail="";
$dbphone="";
$dbtd="";
$cd="";
 $conn = new mysqli($host,$dbusername,$dbdate,$dbenqire);


?>