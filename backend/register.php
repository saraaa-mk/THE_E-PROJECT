<?php
require_once __DIR__ . '/../config/connection.php';
#we require la connection once only, dir means starting from this folder 

#we get the infos from the form
$nom=trim($_POST['nom']);
$prenom=trim($_POST['prenom']);
$email=trim($_POST['email']);
$password=$_POST['mot_de_passe'];
$confirmation=$_POST['confirmation'];


#extra procedures just to make it better
if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($confirmation)){
    header("Location: /THE_E-PROJECT/frontend/register.php?error=empty");
    exit;
}elseif(!preg_match('/^[A-Za-z ]+$/', $nom) || !preg_match('/^[A-Za-z ]+$/', $prenom)){
    header("Location: /THE_E-PROJECT/frontend/register.php?error=name");
    exit;
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    header("Location: /THE_E-PROJECT/frontend/register.php?error=email");
    exit;
}elseif(!preg_match('/[A-Z]/', $password) ||  #at least capital letter
    !preg_match('/[a-z]/', $password) ||  #at least lower letter
    !preg_match('/[0-9]/', $password) || #at least a number 
    !preg_match('/[^A-Za-z0-9]/', $password) || #at least a special character
    strlen($password) < 8) {
    header("Location: /THE_E-PROJECT/frontend/register.php?error=password");
    exit;
}#nchouf ida l confirmation password kima l first password 
elseif($confirmation!==$password){
    header("Location: /THE_E-PROJECT/frontend/register.php?error=unmatched");
    exit;
}

#doka well validate the email cuz kima derna f database its unique
$sql= "SELECT id_utilisateur FROM utilisateur WHERE email=?";
#mysql yhawess 3la had lemail
#rah njbdou l email in a secure way, the easy way tdirlna sql injection 
$stmt= mysqli_prepare($conn, $sql);
#we prepare the query 
mysqli_stmt_bind_param($stmt, "s", $email);
#hadik l ? elli we did earlier we replace it bl email ta3na elli hoi type string so s
mysqli_stmt_execute($stmt);
#well execute the query 
mysqli_stmt_store_result($stmt);
#we store the resultt
if(mysqli_stmt_num_rows($stmt)>0){ #this gives the numbers of accounts found, ida 0 so email doesnt exist else means already exists and we redirect
    header("Location: /THE_E-PROJECT/frontend/register.php?error=exists");
    exit;
}
mysqli_stmt_close($stmt); #and we close the statement


#we hash the password
$hashed_password= password_hash($password, PASSWORD_DEFAULT);
#BACH F DATABASE WE STORE HASHED PASSWORD MCHI PASSWORD DIRECTE ELLI YDKHLLHA YHAKI NORMAL 




#DOKA WELL INSERT THE NEW STUDENT L DATABASE AGAIN THE SECURE WAY 
$sql="INSERT INTO utilisateur (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
$stmt=mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssss", $nom, $prenom, $email, $hashed_password);
if(mysqli_stmt_execute($stmt)){
    header("Location: /THE_E-PROJECT/frontend/login.php?success=1");
    exit;
}else{
    header("Location: /THE_E-PROJECT/frontend/register.php?error=failed");
    exit;
}


#donc on generale wech 3ndna, hadi plus securise 3la wech chefna fl cour its a plus cuz we study cybersecurity so its good to know 
#ki wahed ydir register, nchoufou ida empty feilds w ida names swasswa w email ida valide w password ida strong, apres nchoufou ida
# les email sont duplique, we insert apres letudiant f database ta3na and we direct him bach ydir login 3adi
?>
