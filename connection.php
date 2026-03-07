<?php session_start();

$servername= "mysql.railway.app";
$username= "root";
$password= "";
$database= "csquiz";

//create connection
$conn= mysqli_connect($servername, $username, $password, $database);

//die if connection failed
if($conn==false){
    die("sorry connection failed" .mysqli_connect_error()); 
}

?>
