<?php
include 'connection.php';
$email= $_REQUEST['emailid'];
$password= $_REQUEST['password'];
$sqli= "SELECT * FROM register where Email= '$email' and password= '$password' ";
$result= $conn->query($sqli);
$rw= $result->fetch_assoc();
$value= $result->num_rows;

if($value==1){
    if(mysqli_query($conn,$sqli)){
        $_SESSION['Email']=$email;
        $_SESSION['name']=$rw['Fullname'];
        //$_SESSION['role']=$rw['Role'];
        $_SESSION['user']=$rw['user'];
        if($_SESSION['user']=='admin'){
            header("Location: admin.php");
        }
        else{
            header("Location: user.php");
        }
        
    }else{
        echo("error.".mysqli_error($conn));
        
    }
}
else{
    echo'<script type="text/JavaScript">
    alert("invalid email or password");
    </script>';
}
