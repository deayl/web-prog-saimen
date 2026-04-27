<?php
include "../includes/auth.php";
include "../includes/db.php";

$message = "";

/* UPDATE ORDER STATUS */
if (isset($_POST["update_status"])) {
    $order_id = $_POST["order_id"];
    $order_status = $_POST["order_status"];

    $sql = "UPDATE orders 
            SET order_status = '$order_status' 
            WHERE order_id = '$order_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Order status updated successfully.";
    } else {
        $message = "Error updating order status.";
    }
}

/* DELETE ORDER */
if (isset($_GET["delete"])) {
    $order_id = $_GET["delete"];

    $sql = "DELETE FROM orders WHERE order_id = '$order_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Order deleted successfully.";
    } else {
        $message = "Error deleting order.";
    }
}

/* GET ALL ORDERS */
$orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY order_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Amanah Coffee - Manage Orders</title>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Josefin+Sans:400,700" rel="stylesheet">

  <!-- Custom CSS -->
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

          <li class="nav-item">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
          </li>

          <li class="nav-item">
            <a href="products.php" class="nav-link">Products</a>
          </li>

          <li class="nav-item active">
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


  <!-- Main Content -->
  <section class="ftco-section" style="padding-top: 150px !important;">
    <div class="container">

      <div class="row mb-5">
        <div class="col-md-12">
          <div class="heading-section">
            <span class="subheading">Admin Panel</span>
            <h2>Manage Orders</h2>
            <p>View customer orders and update their order status.</p>
          </div>
        </div>
      </div>

      <?php if ($message != "") { ?>
        <div class="alert alert-info">
          <?php echo $message; ?>
        </div>
      <?php } ?>

      <div class="cart-list">
        <table class="table table-bordered">
          <thead class="thead-primary">
            <tr class="text-center">
              <th>Order ID</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Subtotal</th>
              <th>Status</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <?php if (mysqli_num_rows($orders) > 0) { ?>

              <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

                <?php
                $order_id = $order["order_id"];

                $items_query = mysqli_query(
                    $conn, 
                    "SELECT * FROM order_items WHERE order_id = '$order_id'"
                );
                ?>

                <tr>
                  <td class="text-center">
                    #<?php echo $order["order_id"]; ?>
                  </td>

                  <td>
                    <strong style="color: white;">
                      <?php echo $order["customer_name"]; ?>
                    </strong>
                    <br>
                    <small style="color: #b7a99a;">
                      <?php echo $order["customer_phone"]; ?>
                    </small>
                  </td>

                  <td>
                    <?php while ($item = mysqli_fetch_assoc($items_query)) { ?>
                      <div style="margin-bottom: 8px;">
                        <strong style="color: white;">
                          <?php echo $item["product_name"]; ?>
                        </strong>
                        <br>
                        <small style="color: #b7a99a;">
                          Quantity: <?php echo $item["quantity"]; ?> × 
                          RM <?php echo number_format($item["price"], 2); ?>
                        </small>
                      </div>
                    <?php } ?>
                  </td>

                  <td class="text-center" style="color: #e0b879; font-weight: bold;">
                    RM <?php echo number_format($order["subtotal"], 2); ?>
                  </td>

                  <td>
                    <form method="POST" action="orders.php">
                      <input 
                        type="hidden" 
                        name="order_id" 
                        value="<?php echo $order['order_id']; ?>">

                      <select name="order_status" class="form-control mb-2">
                        <option value="Pending"
                          <?php if ($order["order_status"] == "Pending") echo "selected"; ?>>
                          Pending
                        </option>

                        <option value="Preparing"
                          <?php if ($order["order_status"] == "Preparing") echo "selected"; ?>>
                          Preparing
                        </option>

                        <option value="Completed"
                          <?php if ($order["order_status"] == "Completed") echo "selected"; ?>>
                          Completed
                        </option>

                        <option value="Cancelled"
                          <?php if ($order["order_status"] == "Cancelled") echo "selected"; ?>>
                          Cancelled
                        </option>
                      </select>

                      <button 
                        type="submit" 
                        name="update_status" 
                        class="btn btn-sm btn-primary btn-block">
                        Update
                      </button>
                    </form>
                  </td>

                  <td class="text-center">
                    <?php echo $order["order_date"]; ?>
                  </td>

                  <td class="text-center">
                    <a 
                      href="orders.php?delete=<?php echo $order['order_id']; ?>" 
                      class="btn btn-sm btn-danger"
                      onclick="return confirm('Are you sure you want to delete this order?');">
                      Delete
                    </a>
                  </td>
                </tr>

              <?php } ?>

            <?php } else { ?>

              <tr>
                <td colspan="7" class="text-center" style="color: #b7a99a;">
                  No orders found yet.
                </td>
              </tr>

            <?php } ?>
          </tbody>
        </table>
      </div>

    </div>
  </section>


  <!-- Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>