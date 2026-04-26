<?php
include "admin_config.php";

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="style_product.css?v=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>
<body>
        <nav>
        <div class="logo">
            <h4>Al Shifaa Pharmacy</h4>
        </div>
    <div class="navlinks">
        <a href="user_page.php">Home</a>
        <a href="about_us.php">About Us</a>
    <a href="products.php">Products</a>
    <a href="contact.php">Contact Us</a>
    <div class="logout">
        <button  id="logout" onclick="window.location.href='logout.php'">Log out</button>
    </div>
    <div class="cart_header">
        <div onclick="open_cart()" class="icon_cart">
                    <i class="fa-solid fa-cart-shopping white"></i>
                    <span class="count_items">0</span>
                </div>
                <div class="tottal_price">
                    <p class="price_cart_head">0 L.E</p>

                </div>
            </div>
</div>
   </nav>
   <br>
  <div class="main">
    <div class="cart">
        <div class="top_cart">
            <h3>My Cart <span  class="count_item_card">(0 item in cart)</span></h3>
            <span onclick="close_cart()" class="close-cart"><i class="fa-regular fa-circle-xmark"></i></span>
        </div>
        <div class="items_in_cart">
        </div>
        <div class="bottom_cart">
            <div class="tottal">
                <p>cart subtotal</p>
                <p class="price_cart_tottal">0L.E</p>
            </div>
            <div class="button_cart">

                <a href="javascript:void(0)" class="btn_cart">proceed to check out</a>
                <a href="products.php" class="btn_cart trans_bg">Shop More</a>
            </div>
        </div>

    </div>
</div><?php
include "admin_config.php";
$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>

<div class="displayedproducts">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        
        <div class="displayedproduct">
            <div class="icons">
                <span>
                    <i onclick='addToCart(<?php 
                        echo json_encode([
                            "img" => "uploaded_img/".$row['image'],
                            "name" => $row['name'],
                            "price" => (float)$row['price']
                        ]); 
                    ?>, this)' class="fa-solid fa-cart-arrow-down btn btn-light"></i>
                </span>
                <span><i class="fa-solid fa-heart btn btn-light"></i></span>
                <span><i class="fa-solid fa-share btn btn-light"></i></span>
            </div>

            <img src="uploaded_img/<?php echo $row['image']; ?>" 
                 class="img_product" 
                 alt="<?php echo htmlspecialchars($row['name']); ?>">

            <h5 class="name_product">
                <a href="#"><?php echo $row['name']; ?></a>
            </h5>

            <p class="price"><strong><?php echo $row['price']; ?> L.E</strong></p>
        </div>

        <?php
    }
} else {
    echo "<p>No products found</p>";
}
?>

</div>

    </div>
</div>
<script src="main.js?v=1.0"></script>
<script src="bootstrap.js"></script>
        <script src="jquery-3.7.1.min.js"></script>
            <script src="popper.min.js"></script>
</body>
</html>
