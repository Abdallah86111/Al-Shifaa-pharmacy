<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style1.css?v=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>
<body>
        <nav>
        <div class="logo">
            <h4>Al Shifaa Pharmacy</h4>
        </div>
        <h4>welcome, <?php echo $_SESSION['name'] ?> 👋</h4>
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
</div>
<section class="contact_us">
    <div class="container">
        <h2>Contact Us</h2>
        <p id="p">We'd love to hear from you! Fill out the form below or reach us through our contact details.</p>

        <div class="contact_wrapper">
            <!-- Contact Form -->
            <div class="contact_form">
                <h3>Send Us a Message</h3>
                <form action="send_message.php" method="post">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn_submit">Send Message</button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact_info">
                <h3>Our Contact Info</h3>
                <p><i class="fa-solid fa-location-dot"></i> 6th October, Giza, Egypt</p>
                <p><i class="fa-solid fa-phone"></i> +20 15 587 207 6</p>
                <p><i class="fa-solid fa-envelope"></i> info@alshifaa.com</p>
                <div class="social_icons">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

   <footer class="footer">
       <div class="footer_container">
   
           <div class="footer_col">
               <h3>Al Shifaa Pharmacy</h3>
               <p>Your trusted online pharmacy for health and wellness products.</p>
           </div>
   
           <div class="footer_col">
               <h4>Quick Links</h4>
               <ul>
                   <li><a href="user_page.php">Home</a></li>
                   <li><a href="about_us.php">About Us</a></li>
                   <li><a href="products.php">Products</a></li>
                   <li><a href="contact.php">Contact</a></li>
               </ul>
           </div>
   
           <div class="footer_col">
               <h4>Categories</h4>
               <ul>
                   <li><a href="drugs.html">Drugs</a></li>
                   <li><a href="vitamins.html">Vitamins</a></li>
                   <li><a href="skincare.html">Skin Care</a></li>
                   <li><a href="childcare.html">Child Care</a></li>
               </ul>
           </div>
   
           <div class="footer_col">
               <h4>Follow Us</h4>
               <div class="social_icons">
                   <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                   <a href="#"><i class="fa-brands fa-instagram"></i></a>
                   <a href="#"><i class="fa-brands fa-twitter"></i></a>
               </div>
           </div>
   
       </div>
   
       <div class="footer_bottom">
           <p>© 2025 Al Shifaa Pharmacy. All rights reserved.</p>
       </div>
   </footer>
</body>

<script src="items.js?v=1.0"></script>
<script src="main.js?v=1.0"></script>
</html>