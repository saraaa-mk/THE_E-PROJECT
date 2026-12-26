<?php
$conn=mysqli_connect("localhost","root","","exam_platform");
if(!$conn){
  die("connection failed: " .mysqli_connect_error());
}
#echo"successful connection "; #just to check if the connection is successful
$result=mysqli_query($conn,"SELECT * FROM utilisateur");
?>