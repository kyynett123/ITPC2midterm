<?php

$conn  = mysqli_connect("localhost", "root", "", "book");

if(!$conn){
    die("Connection Error" . mysqli_connect_error());
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM staff WHERE email = '$email' AND password = '$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) >0){
    echo("Success");
    exit();
}

else{
    echo("error");
}

mysqli_close($conn);

?>