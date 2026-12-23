<?php
$conn=mysqli_connect("localhost","root","","exam_platform");
if(!$conn){
  die("connection failed: " .mysqli_conect_error());
}

#echo"successful connection ";



$result=mysqli_query($conn,"SELECT * FROM utilisateur");


/*print_r($a) ;
while($a = mysqli_fetch_assoc($result)){
echo "<br>";
echo $a['id_utilisateur'];
echo "<br>";
echo $a['nom'];
echo "<br>";
echo $a['prenom'];
echo "<br>";
echo $a['email'];
echo "<br>";
echo $a['mot_de_passe'];
echo "<br>";
echo $a['role'];
}*/
?>