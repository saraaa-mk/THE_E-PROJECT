<?php
session_start();
require_once "../config/connection.php";

$error="";

    if(isset($_POST["login"])){

      $email=trim($_POST["email"]);
      $password=$_POST["mot_de_passe"];


      $sql="SELECT * FROM utilisateur WHERE email=?";
      /** @var mysqli $conn */
      $stmt = mysqli_prepare($conn, $sql);  # the prepared  query
      mysqli_stmt_bind_param($stmt,"s",$email);  # connect $email variable to that ?

      mysqli_stmt_execute($stmt); # runs the query with the value $email

      $result= mysqli_stmt_get_result($stmt);

      $user=mysqli_fetch_assoc($result);



      if($user && password_verify($password, $user["mot_de_passe"])){   #does the user exist and is the password correct

        session_regenerate_id(true); #this to secure it change th id we login with cus an attacker can know it and use your account

          $_SESSION["id_utilisateur"]= $user["id_utilisateur"];
          $_SESSION["role"]= $user["role"];

    
              if($user["role"] ==="admin"){
                header("Location: ../admin/dashboard.php");
                exit();


              } else {
                header("Location:  ../etudiant/dashboard.php");
                exit();

              }


          } else {
              $error= "Incorrect email or password!";
            }

  }  
?>



<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

</head>

<body>
  
    <h1>Welcome back</h1>
    <form method="POST" action="">

        <?php if (!empty($error)) : ?>
          <p><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="mot_de_passe" required>

        <br><br>

        <button type="submit" name="login">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

</body>
</html>