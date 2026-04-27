<?php
include "../includes/auth.php";
include "../includes/db.php";

$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total_products FROM products");
$product_data = mysqli_fetch_assoc($product_query);

$order_query = mysqli_query($conn, "SELECT COUNT(*) AS total_orders FROM orders");
$order_data = mysqli_fetch_assoc($order_query);

$message_query = mysqli_query($conn, "SELECT COUNT(*) AS total_messages FROM messages");
$message_data = mysqli_fetch_assoc($message_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Amanah Coffee - Admin Dashboard</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Josefin+Sans:400,700" rel="stylesheet">

  <!-- Your CSS -->
  <link rel="stylesheet" href="../css/modern-amanah.css">
</head>

<body>

  <!-- Admin Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark modern-navbar">
    <div class="container">
      <a class="navbar-brand" href="dashboard.php">
        Amanah<small>Admin</small>
      </a>

      <button 
        class="navbar-toggler" 
        type="button" 
        data-toggle="collapse" 
        data-target="#adminNav">
        Menu
      </button>

      <div class="collapse navbar-collapse" id="adminNav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item active">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
          </li>

          <li class="nav-item">
            <a href="products.php" class="nav-link">Products</a>
          </li>

          <li class="nav-item">
            <a href="orders.php" class="nav-link">Orders</a>
          </li>

          <li class="nav-item">
            <a href="messages.php" class="nav-link">Messages</a>
          </li>

          <li class="nav-item">
            <a href="../logout.php" class="nav-link">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- Dashboard Content -->
  <section class="ftco-section" style="padding-top: 150px !important;">
    <div class="container">

      <div class="row mb-5">
        <div class="col-md-12">
          <div class="heading-section">
            <span class="subheading">Admin Panel</span>
            <h2>Dashboard</h2>
            <p>
              Welcome, <?php echo $_SESSION["admin_username"]; ?>. 
              Manage Amanah Coffee from here.
            </p>
          </div>
        </div>
      </div>

      <div class="row">

        <div class="col-md-4 mb-4">
          <div class="value-card h-100">
            <span class="badge-soft mb-3">Menu</span>
            <h3>Total Products</h3>
            <h2 style="color: #e0b879;">
              <?php echo $product_data["total_products"]; ?>
            </h2>
            <a href="products.php" class="btn btn-primary mt-3">
              Manage Products
            </a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="value-card h-100">
            <span class="badge-soft mb-3">Orders</span>
            <h3>Total Orders</h3>
            <h2 style="color: #e0b879;">
              <?php echo $order_data["total_orders"]; ?>
            </h2>
            <a href="orders.php" class="btn btn-primary mt-3">
              View Orders
            </a>
          </div>
        </div>

        <div class="col-md-4 mb-4">
          <div class="value-card h-100">
            <span class="badge-soft mb-3">Messages</span>
            <h3>Total Messages</h3>
            <h2 style="color: #e0b879;">
              <?php echo $message_data["total_messages"]; ?>
            </h2>
            <a href="messages.php" class="btn btn-primary mt-3">
              View Messages
            </a>
          </div>
        </div>

      </div>

    </div>
  </section>


  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>