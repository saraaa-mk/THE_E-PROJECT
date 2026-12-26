<?php
#ill add the errors part
#hadou les erreurs elli f koul case ta3 ghata darha student f register tkhrejlou a different message, mndirlhach echo bach mtkhasserch linterface
#GHADWA CHOUFI M3A FRONTEND KIFFECH YTAAFICHAW LES ERREURS
$error_message='';
if(isset($_GET['error'])){
  if($_GET['error']=='empty'){
    $error_message="please fill in all feilds";
  }
  elseif($_GET['error'] == 'name'){
    $error_message="name or lastname must contain only letters";
  }
  elseif($_GET['error']=='email'){
    $error_message="enter a valid email please";
  }
  elseif($_GET['error']=='password'){
    $error_message="password has to be at least 8 chars long, has an uppercase, lowecase, a number and a special character";
  }
  elseif($_GET['error']=='exists'){
    $error_message="this email exists already";
  }
  elseif($_GET['error']=='failed'){
    $error_message="something went wrong, please try again";
  }
  elseif($_GET['error']=='unmatched'){
    $error_message="the password you confirmed doesnt match the password u entered first";
  }
}#PS: U CAN CHANGE THE MESSAGES ANA BRK KTEBT WHAT I THOUGHT
#doka in case the registration suceeded 
$success_message='';
if(isset($_GET['success']) && $_GET['success']=='1'){
  $success_message="registration successful you can now log in";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>REGISTER-ExamOn</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="register">
    
  <div class="brand">Exam<span>On</span></div>
  <!--same cat container as login-->
  <div class="signl_img" id="logdiv">
    <img src="images/graduation-cat.webp" alt="Graduation cat">
  </div>
  <div class="logsign">
    <h1 class="sign">Create an account</h1>
    <p class="subtitle">Student registration</p>
    <form action="/THE-E-PROJECT/backend/register.php" method="post">
      <div class="row">
        <div>
          <label for="prenom">First name</label>
          <input type="text" id="prenom" name="prenom" class="containers" required autocomplete="given-name" maxlength="50">
          <!--autocomplete its like the browser's suggestion feature-->
        </div>
        <div>
          <label for="nom">Last name</label>
          <input type="text" id="nom" name="nom" class="containers" required autocomplete="family-name" maxlength="50">
        </div>
      </div>
      <div>
        <label for="email">Email address</label>
        <input type="email" id="email" name="email" class="containers" required placeholder="username@gmail.com" autocomplete="email" maxlength="100">
      </div>
      <div>
        <label for="password">Password</label>
        <input type="password" id="password" name="mot_de_passe" class="containers" required placeholder="At least 8 characters" autocomplete="new-password" minlength="8">
      </div>
      <div>
        <label for="confirmation">Confirm password</label>
        <input type="password" id="confirmation" name="confirmation" class="containers" required placeholder="Re-enter your password" autocomplete="new-password" minlength="8">
      </div>

      <input type="submit" value="Create account">
    </form>
    <p id="cr_acc">Already have an account?<a href="login.html">Log in</a></p>
  </div>

</body>
</html>
