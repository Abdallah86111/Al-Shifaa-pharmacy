<?php

@include 'admin_config.php';

$id = $_GET['edit'];

if(isset($_POST['update_product'])){

   $product_name = $_POST['product_name'];
   $product_price = $_POST['product_price'];
   $product_category = isset($_POST['product_category']) ? $_POST['product_category'] : '';
   $product_image = $_FILES['product_image']['name'];
   $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
   $product_image_folder = 'uploaded_img/'.$product_image;

   if(empty($product_name) || empty($product_price) || empty($product_image)){
      $message[] = 'please fill out all!';    
   }else{

         $update_data = "UPDATE products SET name='$product_name', price='$product_price', image='$product_image', category='$product_category' WHERE id = '$id'";
      $upload = mysqli_query($conn, $update_data);

      if($upload){
         move_uploaded_file($product_image_tmp_name, $product_image_folder);
         header('location:admin_page.php');
      }else{
         $$message[] = 'please fill out all!'; 
      }

   }
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="style2.css?v=1.0">
</head>
<body>

<?php
   if(isset($message)){
      foreach($message as $message){
         echo '<span class="message">'.$message.'</span>';
      }
   }
?>

<div class="update_container">

<div class="admin-product-form-container centered">

   <?php
      
      $select = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
      while($row = mysqli_fetch_assoc($select)){

   ?>
   
   <form action="" method="post" enctype="multipart/form-data">
      <h3 class="title">Update the Product</h3>
      <input type="text" class="box" name="product_name" value="<?php echo $row['name']; ?>" placeholder="enter the product name">
      <input type="number" min="0" class="box" name="product_price" value="<?php echo $row['price']; ?>" placeholder="enter the product price">
      <select name="product_category" class="box" required>
         <option value="">Select category</option>
         <option value="Drugs" <?php if(isset($row['category']) && $row['category']==='Drugs') echo 'selected'; ?>>Drugs</option>
         <option value="Vitamins" <?php if(isset($row['category']) && $row['category']==='Vitamins') echo 'selected'; ?>>Vitamins</option>
         <option value="Child Care" <?php if(isset($row['category']) && $row['category']==='Child Care') echo 'selected'; ?>>Child Care</option>
         <option value="Skin Care" <?php if(isset($row['category']) && $row['category']==='Skin Care') echo 'selected'; ?>>Skin Care</option>
      </select>
      <input type="file" class="box" name="product_image"  accept="image/png, image/jpeg, image/jpg">
      <input type="submit" value="Update Product" name="update_product" class="ubtn">
      <a href="admin_page.php" class="ubtn">Go Back!</a>
   </form>
   


   <?php }; ?>

   

</div>

</div>

</body>
</html>