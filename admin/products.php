<?php
include "../includes/auth.php";
include "../includes/db.php";

$message = "";

/* ADD PRODUCT */
if (isset($_POST["add_product"])) {
    $product_name = $_POST["product_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $image = $_POST["image"];
    $status = $_POST["status"];

    $sql = "INSERT INTO products (product_name, description, price, stock, image, status)
            VALUES ('$product_name', '$description', '$price', '$stock', '$image', '$status')";

    if (mysqli_query($conn, $sql)) {
        $message = "Product added successfully.";
    } else {
        $message = "Error adding product.";
    }
}

/* UPDATE PRODUCT */
if (isset($_POST["update_product"])) {
    $product_id = $_POST["product_id"];
    $product_name = $_POST["product_name"];
    $description = $_POST["description"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $image = $_POST["image"];
    $status = $_POST["status"];

    $sql = "UPDATE products 
            SET product_name='$product_name',
                description='$description',
                price='$price',
                stock='$stock',
                image='$image',
                status='$status'
            WHERE product_id='$product_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Product updated successfully.";
    } else {
        $message = "Error updating product.";
    }
}

/* DELETE PRODUCT */
if (isset($_GET["delete"])) {
    $product_id = $_GET["delete"];

    $sql = "DELETE FROM products WHERE product_id='$product_id'";

    if (mysqli_query($conn, $sql)) {
        $message = "Product deleted successfully.";
    } else {
        $message = "Error deleting product.";
    }
}

/* GET PRODUCT FOR EDIT */
$edit_product = null;

if (isset($_GET["edit"])) {
    $product_id = $_GET["edit"];
    $edit_query = mysqli_query($conn, "SELECT * FROM products WHERE product_id='$product_id'");
    $edit_product = mysqli_fetch_assoc($edit_query);
}

/* GET ALL PRODUCTS */
$products = mysqli_query($conn, "SELECT * FROM products ORDER BY product_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Amanah Coffee - Manage Products</title>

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

          <li class="nav-item active">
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


  <!-- Main Content -->
  <section class="ftco-section" style="padding-top: 150px !important;">
    <div class="container">

      <div class="row mb-5">
        <div class="col-md-12">
          <div class="heading-section">
            <span class="subheading">Admin Panel</span>
            <h2>Manage Products</h2>
            <p>Add, edit, delete products and update stock.</p>
          </div>
        </div>
      </div>

      <?php if ($message != "") { ?>
        <div class="alert alert-info">
          <?php echo $message; ?>
        </div>
      <?php } ?>

      <div class="row">

        <!-- Add / Edit Product Form -->
        <div class="col-lg-4 mb-5">
          <div class="contact-form">

            <h3 style="color: white; font-family: 'Josefin Sans', sans-serif;">
              <?php echo $edit_product ? "Edit Product" : "Add Product"; ?>
            </h3>

            <form method="POST" action="products.php">

              <?php if ($edit_product) { ?>
                <input 
                  type="hidden" 
                  name="product_id" 
                  value="<?php echo $edit_product['product_id']; ?>">
              <?php } ?>

              <div class="form-group">
                <label style="color: #e0b879;">Product Name</label>
                <input 
                  type="text" 
                  name="product_name" 
                  class="form-control"
                  value="<?php echo $edit_product ? $edit_product['product_name'] : ''; ?>"
                  required>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Description</label>
                <textarea 
                  name="description" 
                  class="form-control" 
                  rows="3"
                  required><?php echo $edit_product ? $edit_product['description'] : ''; ?></textarea>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Price</label>
                <input 
                  type="number" 
                  step="0.01" 
                  name="price" 
                  class="form-control"
                  value="<?php echo $edit_product ? $edit_product['price'] : ''; ?>"
                  required>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Stock</label>
                <input 
                  type="number" 
                  name="stock" 
                  class="form-control"
                  value="<?php echo $edit_product ? $edit_product['stock'] : ''; ?>"
                  required>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Image Path</label>
                <input 
                  type="text" 
                  name="image" 
                  class="form-control"
                  placeholder="images/menu-1.jpg"
                  value="<?php echo $edit_product ? $edit_product['image'] : ''; ?>"
                  required>
              </div>

              <div class="form-group">
                <label style="color: #e0b879;">Status</label>
                <select name="status" class="form-control">
                  <option value="Available"
                    <?php if ($edit_product && $edit_product['status'] == 'Available') echo 'selected'; ?>>
                    Available
                  </option>

                  <option value="Unavailable"
                    <?php if ($edit_product && $edit_product['status'] == 'Unavailable') echo 'selected'; ?>>
                    Unavailable
                  </option>
                </select>
              </div>

              <?php if ($edit_product) { ?>
                <button type="submit" name="update_product" class="btn btn-primary btn-block">
                  Update Product
                </button>

                <a href="products.php" class="btn btn-outline-primary btn-block mt-3">
                  Cancel Edit
                </a>
              <?php } else { ?>
                <button type="submit" name="add_product" class="btn btn-primary btn-block">
                  Add Product
                </button>
              <?php } ?>

            </form>

          </div>
        </div>


        <!-- Product List -->
        <div class="col-lg-8">
          <div class="cart-list">
            <table class="table table-bordered">
              <thead class="thead-primary">
                <tr class="text-center">
                  <th>Image</th>
                  <th>Product</th>
                  <th>Price</th>
                  <th>Stock</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>

              <tbody>
                <?php while ($row = mysqli_fetch_assoc($products)) { ?>
                  <tr class="text-center">
                    <td>
                      <img 
                        src="../<?php echo $row['image']; ?>" 
                        alt="<?php echo $row['product_name']; ?>"
                        style="width: 70px; height: 70px; object-fit: cover; border-radius: 12px;">
                    </td>

                    <td class="text-left">
                      <strong style="color: white;">
                        <?php echo $row["product_name"]; ?>
                      </strong>
                      <br>
                      <small style="color: #b7a99a;">
                        <?php echo $row["description"]; ?>
                      </small>
                    </td>

                    <td style="color: #e0b879;">
                      RM <?php echo number_format($row["price"], 2); ?>
                    </td>

                    <td>
                      <?php echo $row["stock"]; ?>
                    </td>

                    <td>
                      <?php if ($row["status"] == "Available") { ?>
                        <span class="badge badge-success">Available</span>
                      <?php } else { ?>
                        <span class="badge badge-danger">Unavailable</span>
                      <?php } ?>
                    </td>

                    <td>
                      <a 
                        href="products.php?edit=<?php echo $row['product_id']; ?>" 
                        class="btn btn-sm btn-outline-primary mb-2">
                        Edit
                      </a>

                      <a 
                        href="products.php?delete=<?php echo $row['product_id']; ?>" 
                        class="btn btn-sm btn-danger"
                        onclick="return confirm('Are you sure you want to delete this product?');">
                        Delete
                      </a>
                    </td>
                  </tr>
                <?php } ?>
              </tbody>

            </table>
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