<?php
session_start();
include "includes/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = md5($_POST["password"]);

    $sql = "SELECT * FROM admins WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION["admin_logged_in"] = true;
        $_SESSION["admin_username"] = $username;

        header("Location: admin/dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Amanah Coffee - Admin Login</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Josefin+Sans:400,700" rel="stylesheet">

  <!-- Your CSS -->
  <link rel="stylesheet" href="css/modern-amanah.css">
</head>

<body>

  <section class="modern-hero" style="background-image: url(images/bg_3.jpg); min-height: 100vh !important;">
    <div class="container hero-content">

      <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="col-md-6 col-lg-5">

          <div class="contact-form">

            <div class="text-center mb-4">
              <h2 style="color: white; font-family: 'Josefin Sans', sans-serif;">
                Admin Login
              </h2>
              <p>Login to manage menu, stock, and orders.</p>
            </div>

            <?php if ($error != "") { ?>
              <div class="alert alert-danger">
                <?php echo $error; ?>
              </div>
            <?php } ?>

            <form method="POST" action="login.php">

              <div class="form-group">
                <label style="color: #e0b879;">Username</label>
                <input 
                  type="text" 
                  name="username" 
                  class="form-control" 
                  placeholder="Enter username"
                  required>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Password</label>
                <input 
                  type="password" 
                  name="password" 
                  class="form-control" 
                  placeholder="Enter password"
                  required>
              </div>

              <button type="submit" class="btn btn-primary btn-block py-3">
                Login
              </button>

              <a href="index.html" class="btn btn-outline-primary btn-block mt-3">
                Back to Website
              </a>

            </form>

            <div class="mt-4 text-center">
              <small style="color: #b7a99a;">
                Demo login: admin / admin123
              </small>
            </div>

          </div>

        </div>
      </div>

    </div>
  </section>

</body>
</html>