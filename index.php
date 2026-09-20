<?php
include 'db_connect.php';

$query = "SELECT * FROM products";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyShop - Home</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* CSS for carousel */
    .carousel {
      position: relative;
      width: 100%;
      height: 400px;
      overflow: hidden;
    }
    .carousel-images {
      display: flex;
      transition: transform 1s ease-in-out;
    }
    .carousel-images img {
      width: 100%;
      height: 400px;
      object-fit: cover;
    }
    .carousel-nav {
      position: absolute;
      top: 50%;
      width: 100%;
      display: flex;
      justify-content: space-between;
      transform: translateY(-50%);
    }
    .prev, .next {
      background: rgba(0, 0, 0, 0.5);
      color: white;
      padding: 10px;
      cursor: pointer;
      font-size: 20px;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <div class="logo">MonoKart

    </div>

    <div class="nav-links">
      <a href="#">Home</a>
      <a href="/myshop/all_product.php">Products</a>
      <a href="ABOUT.html">About</a>
      <a href="CONTACT.php">Contact</a>
      <a href="login.php">LOGIN</a>
  
  <a href="cart.php">🛒 Cart</a>
  <a href="checkout.php">💳 Checkout</a>
    </div>

    <div class="action-buttons">
      
  <div class="search-container">
    <input type="text" placeholder="Search products...">
    <i class=""></i>
  </div>
      <button class="cart-button" a href="/Cart.HTML">Cart</button>
    </div>
  </div>

  <!-- Hero Section with Carousel -->
   <!--this is a merge-branch-conflict-practice-->

  <section class="hero" id="hq">
    <h2 class="container">Discover the Latest in Men's Fashion</h2>
    <p class="p1">Trendy, Comfortable & Affordable Clothing</p>
    <div class="carousel">
      <div class="carousel-images">
        <img src="assets/images/carousel-image-1.jpg" alt="Fashion 1">
        <img src="assets/images/carousel-image-2.jpg" alt="Fashion 2">
        <img src="assets/images/carousel-image-3.jpg" alt="Fashion 3">
        <img src="assets/images/carousel-image-1.jpg" alt="Fashion 1">
        <img src="assets/images/carousel-image-2.jpg" alt="Fashion 2">
        <img src="assets/images/carousel-image-3.jpg" alt="Fashion 3">
      </div>
      
      <div class="carousel-nav">
        <span class="prev" onclick="moveSlide(-1)">&#10094;</span>
        <span class="next" onclick="moveSlide(1)">&#10095;</span>
      </div>
    </div>
    
  </section>
  <div><h3>STYLES IN SPOTLIGHT</h3></div>

  <section class="category-section">
    <div class="category-box small">
      <img src="assets/images/category-box-img-1.jpg" alt="Teen T's">
      <div class="category-content">
        <div class="category-title">Teen T's</div>
        <div class="category-desc">Trendy styles with great comfort & quality.</div>
      </div>
    </div>

    <div class="category-box large">
      <img src="assets/images/category-box-img-2.jpg" alt="Glasses">
      <div class="category-content">
        <div class="category-title">Glasses</div>
        <div class="category-desc">Fashion-forward eyewear with premium quality.</div>
      </div>
    </div>

    <div class="category-box small">
      <img src="assets/images/category-box-img-3.jpg" alt="Bottoms">
      <div class="category-content">
        <div class="category-title">Bottoms</div>
        <div class="category-desc">Comfortable and stylish bottoms for daily wear.</div>
      </div>
    </div>

    <div class="category-box large">
      <img src="assets/images/category-box-img-4.jpg" alt="Wild Winter">
      <div class="category-content">
        <div class="category-title">Wild Winter</div>
        <div class="category-desc">Warm jackets with bold designs for the season.</div>
      </div>
    </div>

    <div class="category-box small">
      <img src="assets/images/category-box-img-5.jpg" alt="Jackets">
      <div class="category-content">
        <div class="category-title">Jackets</div>
        <div class="category-desc">Premium quality jackets with modern looks.</div>
      </div>
    </div>
    <div class="category-box small">
      <img src="assets/images/category-box-img-6.jpg" alt="watch">
      <div class="category-content">
        <div class="category-title">Jackets</div>
        <div class="category-desc">Premium quality jackets with modern looks.</div>
      </div>
    </div>
  </section>
 

===================
<section class="about">
  <div class="about-container">
    <div class="about-content">
     
      <h2 class="ab-tx">About Us</h2>
      <p>
        Welcome to MyShop – your ultimate destination for stylish and affordable men's fashion.
        We believe that every man deserves to look and feel his best, without compromising on quality or budget.
        
        From timeless classics to the latest trends, our collection is carefully curated to suit every style and occasion.
        Whether you are dressing for work, a casual outing, or a special event, we've got you covered.
        
        At MyShop, fashion meets comfort.
        Join thousands of happy customers and experience effortless shopping with us!
      </p>
    </div>
  </div>
</section>
<div><h3>Categories</h3></div>
<section class="product-sec">
<div class="gallery">
      <div class="card card1"></div>
      <div class="card card2"></div>
      <div class="card card3"></div> <!-- Center card -->
      <div class="card card4"></div>
      <div class="card card5"></div>
      
    </div>
  </section>
  <section class="products">
    <h2>SHOP BY FANDOM</h2>
    <div class="product-grid">
      <div class="product">
        <div class="product-image-container">
          <img class="product-image1" src="assets/images/product-image-1.jpg" alt="T-Shirt">
          <img class="product-image-hover1" src="assets/images/product-image-hover-1.jpg" alt="T-Shirt Hover">
        </div>
        <h3>Casual T-Shirt</h3>
    <?php $row = mysqli_fetch_assoc($result)?>
       <div class="product-description">
          <p class="product-name">KB TEAM SPIRIT</p>
          <p class="product-details">Typographic Print Round-Neck T-Shirt</p>
          <div class="product-rating">
            <span>4.1</span>
            <span>500 Ratings</span>
          </div>
          <p class="price">
            ₹102 <span class="mrp">MRP₹299</span> <span class="discount">(66% off)</span>
          </p>
        </div>
      <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
      </div>
      
      <div class="product">
        <div class="product-image-container">
          <img class="product-image1" src="assets/images/product-image-2.jpg" alt="Shirt">
          <img class="product-image-hover1" src="assets/images/product-image-hover-2.jpg" alt="Shirt Hover">
        </div>
        <h3>Formal Shirt</h3>
         <?php $row = mysqli_fetch_assoc($result)?>
        <div class="product-description">
          <p class="product-name">CLASSIC FORMAL</p>
          <p class="product-details">Plain Cotton Long-Sleeve Shirt</p>
          <div class="product-rating">
            <span>4.5</span>
            <span>320 Ratings</span>
          </div>
          <p class="price">
            ₹749 <span class="mrp">MRP₹1299</span> <span class="discount">(42% off)</span>
          </p>
        </div>
         <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>>
      </div>
  
      <div class="product">
        <div class="product-image-container">
          <img class="product-image1" src="assets/images/product-image-3.jpg" alt="Jeans">
          <img class="product-image-hover1" src="assets/images/product-image-hover-3.jpg" alt="Jeans Hover">
        </div>
        
        <h3>Denim Jeans</h3>
      <?php $row = mysqli_fetch_assoc($result)?>
        <div class="product-description">
          <p class="product-name">DARK BLUE DENIM</p>
          <p class="product-details">Slim-Fit Denim Jeans</p>
          <div class="product-rating">
            <span>4.3</span>
            <span>650 Ratings</span>
          </div>
          <p class="price">
            ₹899 <span class="mrp">MRP₹1499</span> <span class="discount">(40% off)</span>
          </p>
        </div>
        <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
      </div>
  
      <div class="product">
        <img src="assets/images/product-image-4.jpg" alt="Jacket">
        <img class="product-image-hover" src="assets/images/product-image-hover-4.jpg" alt="Jeans Hover">
        <h3>Winter Jacket</h3>
        <?php $row = mysqli_fetch_assoc($result)?>
        <div class="product-description">
          <p class="product-name">THERMAL WINTER</p>
          <p class="product-details">Heavy Insulated Hooded Jacket</p>
          <div class="product-rating">
            <span>4.8</span>
            <span>200 Ratings</span>
          </div>
          <p class="price">
            ₹1299 <span class="mrp">MRP₹1999</span> <span class="discount">(35% off)</span>
          </p>
        </div>
         <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
      </div>
      
      <div class="product">
        <img src="assets/images/product-image-5.jpg" alt="Polo Shirt">
        <img class="product-image-hover" src="assets/images/product-image-hover-5.jpg" alt="Jeans Hover">
        <h3>Polo Shirt</h3>
         <?php $row = mysqli_fetch_assoc($result)?>
        <div class="product-description">
          <p class="product-name">CASUAL POLO</p>
          <p class="product-details">Cotton Polo Shirt for Everyday Wear</p>
          <div class="product-rating">
            <span>4.2</span>
            <span>420 Ratings</span>
          </div>
          <p class="price">
            ₹699 <span class="mrp">MRP₹999</span> <span class="discount">(30% off)</span>
          </p>
        </div>
         <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
      </div>
      
      <div class="product">
        <img src="assets/images/product-image-6.jpg" alt="Shorts">
        <img class="product-image-hover" src="assets/images/product-image-hover-6.jpg" alt="Jeans Hover">
        <h3>Comfortable Shorts</h3>
        <p>₹399</p>
        <div class="product-description">
          <p class="product-name">SPORTY COMFORT</p>
          <p class="product-details">Relaxed Fit Cotton Shorts</p>
          <div class="product-rating">
            <span>4.0</span>
            <span>300 Ratings</span>
          </div>
          <p class="price">
            ₹349 <span class="mrp">MRP₹499</span> <span class="discount">(30% off)</span>
          </p>
        </div>
        <a href="product.php?id=<?php echo $row['id']; ?>">View Product</a>
      </div>
    </div>
    </div>
  </section>
  



  <section class="testimonials">
    <h2>What Our Customers Say</h2>
    <div class="testimonial-cards">
      <div class="testimonial">
        <p>"Monokart's clothes are premium and perfectly fit my everyday needs!"</p>
        <h4>- Priya, Delhi</h4>
      </div>
      <div class="testimonial">
        <p>"Stylish, comfortable, and affordable! I'm impressed with the quality."</p>
        <h4>- Ravi, Mumbai</h4>
      </div>
      <div class="testimonial">
        <p>"Quick delivery and premium packaging. I’ll shop again soon!"</p>
        <h4>- Neha, Bangalore</h4>
      </div>
       
    </div>
  </section>

  <section class="newsletter">
    <h2>Stay Updated!</h2>
    <p>Subscribe to our newsletter for exclusive deals and new arrivals.</p>
    <form onsubmit="subscribeNewsletter(event)">
      <input type="email" id="newsletterEmail" placeholder="Enter your email" required />
      <button type="submit">Subscribe</button>
    </form>
    <p class="message" id="newsletterMessage"></p>
  </section>

  <script>
    function subscribeNewsletter(event) {
      event.preventDefault();
      const email = document.getElementById('newsletterEmail').value;
      const message = document.getElementById('newsletterMessage');

      // Save to localStorage as dummy behavior
      let subscribers = JSON.parse(localStorage.getItem('newsletterSubscribers')) || [];
      if (!subscribers.includes(email)) {
        subscribers.push(email);
        localStorage.setItem('newsletterSubscribers', JSON.stringify(subscribers));
        message.textContent = "✅ Thanks for subscribing!";
        message.style.color = "green";
      } else {
        message.textContent = "⚠️ You're already subscribed!";
        message.style.color = "orange";
      }

      document.getElementById('newsletterEmail').value = "";
    }
  </script>

<footer style="background-color:#1e1e2f; color:#eee; font-family:'Segoe UI', sans-serif; padding:40px 20px 20px;">
  <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:40px; max-width:1200px; margin:auto;">
    
    <div style="flex:1 1 200px;">
      <h2 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Monokart</h2>
      <p style="font-size:14px; color:#aaa;">Your trusted fashion store</p>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Support</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="contact.php" style="color:#ccc; text-decoration:none; font-size:14px;">Contact Us</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Returns</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Shipping Info</a></li>
      </ul>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Follow Us</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Instagram</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Facebook</a></li>
        <li style="margin-bottom:10px;"><a href="#" style="color:#ccc; text-decoration:none; font-size:14px;">Twitter</a></li>
      </ul>
    </div>

    <div style="flex:1 1 150px;">
      <h4 style="font-size:1.2rem; margin-bottom:10px; color:#00bcd4;">Admin</h4>
      <ul style="list-style:none; padding:0; margin:0;">
        <li style="margin-bottom:10px;"><a href="admin_login.php" style="color:#ccc; text-decoration:none; font-size:14px;">👨‍💻 Admin Login</a></li>
      </ul>
    </div>

  </div>

  <div style="margin-top:30px; border-top:1px solid #333; text-align:center; padding:15px; font-size:14px; color:#aaa;">
    <p>&copy; <?php echo date('Y'); ?> Monokart.in • All Rights Reserved</p>
  </div>
</footer>





  <script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-images img');
    const totalSlides = slides.length;

    function moveSlide(direction) {
      currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
      const offset = -currentSlide * 100;
      document.querySelector('.carousel-images').style.transform = `translateX(${offset}%)`;
    }

 
  

  </script>
</body>
</html>
