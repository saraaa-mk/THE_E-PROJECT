<?php
session_start();
if(!isset($_SESSION['id_utilisateur'])){
    header("Location: /THE_E-PROJECT/frontend/student/login.php"); #redirect to the login page ta3 l frontend elli fiha form
    exit;
    #this is for protection, we check if someone is logged in bach mchi he copies the ur and ydkhoul directe ll platform
}
function requireRole($role){
    if($_SESSION['role'] !== $role){
        exit("Access denied");
    }
#this one will be used in many other files to check ida his role allows him to be here wla lala 
}
?>