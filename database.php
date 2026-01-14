<?php 

$username = "root";
$password = "";
$database = "php_mysql";
$hostname = "localhost";

$conn = mysqli_connect($hostname, $username, $password, $database) ;

if(!$conn){
    die("Connection failed: ". mysqli_connect_error());
}else
    echo "couldn't connect";
?>