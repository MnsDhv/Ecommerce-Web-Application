<?php
include 'db_connect.php';

if (!isset($_GET['id'])) {
    echo "<h2 style='color: red;'>❌ Product ID is missing in URL.</h2>";
    exit;
}

$id = intval($_GET['id']); // Secure the ID

// Fetch product data safely
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<h2 style='color: red;'>❌ Product not found.</h2>";
    exit;
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?php echo htmlspecialchars($product['name']); ?> - Monokart</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      background: #fefcf9;
      color: #333;
    }

    header {
      background-color: #4b2e2e;
      color: #fff;
      text-align: center;
      padding: 20px;
      font-size: 1.5rem;
    }

    .product-container {
      display: flex;
      flex-wrap: wrap;
      padding: 30px;
      gap: 40px;
      justify-content: center;
    }

    .gallery {
      flex: 1;
      min-width: 280px;
    }

    .gallery img {
      width: 100%;
      border-radius: 12px;
      object-fit: cover;
    }

    .details {
      flex: 1;
      min-width: 280px;
    }

    .details h2 {
      font-size: 1.8rem;
      margin-bottom: 10px;
    }

    .rating {
      font-size: 1rem;
      color: #ff9933;
      margin-bottom: 10px;
    }

    .price {
      font-size: 1.5rem;
      color: #4b2e2e;
      margin-bottom: 10px;
    }

    .desc {
      font-size: 0.95rem;
      color: #555;
      margin-bottom: 20px;
    }

    .details label {
      display: block;
      margin-top: 15px;
      font-weight: 500;
    }

    #size, #quantity {
      padding: 8px;
      margin-top: 5px;
      width: 100%;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .buttons {
      margin-top: 25px;
      display: flex;
      gap: 15px;
    }

    .btn {
      background-color: #4b2e2e;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn:hover {
      background-color: #5d3a3a;
    }

    .btn.secondary {
      background-color: #ddd;
      color: #333;
    }

    .btn.secondary:hover {
      background-color: #ccc;
    }

    @media (max-width: 768px) {
      .product-container {
        flex-direction: column;
        align-items: center;
      }

      .gallery, .details {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Monokart</h1>
  </header>

  <main class="product-container">
    <div class="gallery">
      <img id="mainImage" src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product" />
    </div>

    <div class="details">
      <h2><?php echo htmlspecialchars($product['name']); ?></h2>
      <div class="rating">⭐⭐⭐⭐☆ (4.0)</div>
      <p class="price">₹<?php echo $product['price']; ?></p>
      <p class="desc"><?php echo htmlspecialchars($product['description']); ?></p>

      <label for="size">Size:</label>
      <select id="size">
        <option value="S">S</option>
        <option value="M" selected>M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
      </select>

      <label for="quantity">Quantity:</label>
      <input type="number" id="quantity" min="1" value="1">

      <div class="buttons">
        <form method="post" action="cart.php">
  <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
  <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
  <input type="hidden" name="price" value="<?php echo $product['price']; ?>">
  <input type="hidden" name="image" value="<?php echo $product['image']; ?>">
  <input type="hidden" name="size" id="form_size" value="M">
  <input type="hidden" name="quantity" id="form_quantity" value="1">
  <button type="submit" class="btn">🛒 Add to Cart</button>
      </div>
    </div>
  </main>

  <script>
    document.getElementById("quantity").addEventListener("input", function () {
    document.getElementById("form_quantity").value = this.value;
  });

  document.getElementById("size").addEventListener("change", function () {
    document.getElementById("form_size").value = this.value;
  });
  
 // document.getElementById("quantity").addEventListener("input", function () {
   // document.getElementById("form_quantity").value = this.value;
  //});



    function addToWishlist() {
      const product = {
        id: <?php echo $product['id']; ?>,
        name: "<?php echo addslashes($product['name']); ?>",
        price: <?php echo $product['price']; ?>,
        image: "<?php echo addslashes($product['image']); ?>"
      };

      let wishlist = JSON.parse(localStorage.getItem("wishlist")) || [];
      wishlist.push(product);
      localStorage.setItem("wishlist", JSON.stringify(wishlist));

      alert("❤️ Added to wishlist!");
    }
  </script>
  

</body>
</html>
