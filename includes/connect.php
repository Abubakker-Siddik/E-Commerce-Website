<?php
$con=mysqli_connect('localhost','root','','mystore');
if(!$con){
    die("Connection failed" . ($con ? mysqli_error($con) : "Unknown error"));
}
?>