<?php

$conn = mysqli_connect("localhost","root","","student");

if ($conn){
    die("Connection Failed");
}

$username = $_POST('username');
$password = $_POST('password');

$sql = " SELECT * FROM instructor Where email='$username' AND password='$password'";
$result = mysqli_query($conn,$sql);

if (mysqli_num_row($result)>0){
    header("Location:home.html");
  

}else{
    echo"Failed";
}
mysqli_close($conn);
?>