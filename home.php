<?php

include 'components/connect.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

include 'components/wishlist_cart.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Prashant's Store</title>

   <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<!-- Navigation Bar -->
<nav style="background: linear-gradient(135deg, #4CAF50, #2E8B57); padding: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); font-size: 20px;">
   <ul style="list-style: none; display: flex; justify-content: space-around; align-items: center; padding: 0; margin: 0;">
      <li><a href="category.php?category=laptop" style="text-decoration: none; color: #fff; font-weight: bold;">Laptops</a></li>
      <li><a href="category.php?category=clothes" style="text-decoration: none; color: #fff; font-weight: bold;">Clothes</a></li>
      <li><a href="category.php?category=camera" style="text-decoration: none; color: #fff; font-weight: bold;">Camera</a></li>
      <li><a href="category.php?category=shoes" style="text-decoration: none; color: #fff; font-weight: bold;">Shoes</a></li>
      <li><a href="category.php?category=fridge" style="text-decoration: none; color: #fff; font-weight: bold;">Fridge</a></li>
      <li><a href="category.php?category=washing" style="text-decoration: none; color: #fff; font-weight: bold;">Washing Machine</a></li>
      <li><a href="category.php?category=smartphone" style="text-decoration: none; color: #fff; font-weight: bold;">Smartphone</a></li>
      <li><a href="category.php?category=watch" style="text-decoration: none; color: #fff; font-weight: bold;">Watch</a></li>
   </ul>
</nav>

<!-- Home Slider -->
<div class="home-bg">
<section class="home">
   <div class="swiper home-slider">
      <div class="swiper-wrapper">
         <div class="swiper-slide slide">
            <div class="image"><img src="images/home-img-1.png" alt=""></div>
            <div class="content">
               <span>Upto 50% Off</span>
               <h3>Latest Smartphones</h3>
               <a href="category.php?category=smartphone" class="btn">Shop Now</a>
            </div>
         </div>
         <div class="swiper-slide slide">
            <div class="image"><img src="images/home-img-2.png" alt=""></div>
            <div class="content">
               <span>Upto 50% off</span>
               <h3>Latest Watches</h3>
               <a href="category.php?category=watch" class="btn">Shop Now</a>
            </div>
         </div>
         <div class="swiper-slide slide">
            <div class="image"><img src="images/home-img-3.png" alt=""></div>
            <div class="content">
               <span>Upto 50% off</span>
               <h3>Latest Headsets</h3>
               <a href="shop.php" class="btn">Shop Now</a>
            </div>
         </div>
      </div>
      <div class="swiper-pagination"></div>
   </div>
</section>
</div>

<!-- Latest Products Section -->
<section class="home-products">
   <h1 class="heading">Latest Products</h1>
   <div class="product-container">
      <?php
         $select_products = $conn->prepare("SELECT * FROM `products`");
         $select_products->execute();
         if($select_products->rowCount() > 0){
            while($fetch_product = $select_products->fetch(PDO::FETCH_ASSOC)){
      ?>
      <form action="" method="post" class="product-item">
         <input type="hidden" name="pid" value="<?= $fetch_product['id']; ?>">
         <input type="hidden" name="name" value="<?= $fetch_product['name']; ?>">
         <input type="hidden" name="price" value="<?= $fetch_product['price']; ?>">
         <input type="hidden" name="image" value="<?= $fetch_product['image_01']; ?>">

         <button class="fas fa-heart" type="submit" name="add_to_wishlist"></button>
         <a href="quick_view.php?pid=<?= $fetch_product['id']; ?>" class="fas fa-eye"></a>
         <img src="uploaded_img/<?= $fetch_product['image_01']; ?>" alt="">
         <div class="name"><?= $fetch_product['name']; ?></div>
         <div class="flex">
            <div class="price"><span>Rs </span><?= $fetch_product['price']; ?><span>/-</span></div>
            <input type="number" name="qty" class="qty" min="1" max="99" onkeypress="if(this.value.length == 2) return false;" value="1">
         </div>
         <input type="submit" value="Add to Cart" class="btn" name="add_to_cart">
      </form>
      <?php
            }
         } else {
            echo '<p class="empty">No products added yet!</p>';
         }
      ?>
   </div>
</section>

<!-- Styles -->
<style>
   .home-bg { height: 50vh; }

   .swiper-slide img {
      width: 70%;
      max-height: 200px;
      object-fit: contain;
   }

   .product-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
   }

   .product-item {
      width: calc(20% - 30px);
      padding: 15px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      position: relative;
   }

   .product-item:hover {
      transform: translateY(-5px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
   }

   .product-item img {
      width: 100%;
      border-radius: 10px;
   }

   .product-item .flex {
      display: flex;
      justify-content: space-between;
      align-items: center;
   }

   .product-item button,
   .product-item a {
      font-size: 15px;
      padding: 10px;
      border: none;
      border-radius: 50%;
      color: #fff;
      cursor: pointer;
      transition: 0.3s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
   }

   .product-item button {
      background: #ff6b6b;
   }

   .product-item button:hover {
      background: #ff4c4c;
      transform: scale(1.1);
   }

   .product-item a {
      background: #4CAF50;
      margin-left: 10px;
   }

   .product-item a:hover {
      background: #2E8B57;
      transform: scale(1.1);
   }
</style>

<?php include 'components/footer.php'; ?>

<!-- Scripts -->
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script src="js/script.js"></script>

<script>
   var swiper = new Swiper(".home-slider", {
      loop: true,
      autoplay: {
         delay: 3000,
         disableOnInteraction: false,
      },
      pagination: {
         el: ".swiper-pagination",
         clickable: true,
      },
   });
</script>

</body>
</html>
