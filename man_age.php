<?php
include "connnection.php";

$sqli= " SELECT * FROM course ";
$result= $conn->query($sqli);
$rw= $result->fetch_assoc();
$value= $result->num_rows;
