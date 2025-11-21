<?php 
include 'connection.php'; 
$fullname= $_REQUEST['fullname'];
$user= $_REQUEST['user'];
$email= $_REQUEST['emailid'];
$password= $_REQUEST['password'];

//insert into database table
$sql="INSERT INTO register(Fullname, user, Email, Password) VALUES('$fullname' , '$user' , '$email' , '$password')";

if (mysqli_query($conn, $sql)){
    $_SESSION['Email']=$email;
    echo "submitted successfully";
    header("Location:login.html");
}
else{
    echo "error". mysqli_error($conn);
}
mysqli_close($conn);
?>