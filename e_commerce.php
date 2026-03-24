<?php
include('connect.php');
$sql = "SELECT * FROM product";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KItchenette</title>
    <link rel="stylesheet" href="bootstrap.min.css">
    <style>

      * body,html {
        margin: 0;
        padding: 0;
      }

      html, body {
        height: 100%;
      }

      body {
        display: flex;
        flex-direction: column;
      }
        /*Navigation*/
header {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  background-color: #fff9dc; 
  padding: 15px 20px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.2);
  z-index: 99;
}

#nav-bar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  max-width: 1200px;
  margin: auto;
  flex-wrap: wrap;
  gap: 10px;

}

#logo {
  font-family: harlow, cursive;
  font-size: 1.8rem;
  color: #333;
  
}

nav {
  flex: 1;
  display: flex;
  justify-content: center; 
  align-items: center;
}

nav ul {
  list-style: none;
  display: flex;
  justify-content: center; 
  gap: 15px;
  padding: 0;
  margin: 0;
  flex: 1; 

}

nav a {
  text-decoration: none;
  color: #fff;
  background-color: #FFD166; 
  padding: 8px 15px;
  border-radius: 10px;
  font-weight: bold;
}

nav a:hover {
  background-color: #FF914D; 
  color: #fff; 
}

#nav-actions {
  display: flex;
  gap: 10px;
  align-items: center;
}

#search-bar {
  padding: 8px;
  border-radius: 8px;
  border: 1px solid #ccc;
  background-color: #FFF8E7; 
}

#search-btn {
  padding: 8px 12px;
  border: none;
  border-radius: 8px;
  background-color: #FFD166; 
  color: #333; 
  font-weight: bold;
  cursor: pointer;
}

#search-btn:hover {
  background-color: #FF914D; 
  color: #fff;
}

#cart-btn {
  padding: 8px 12px;
  border: none;
  border-radius: 8px;
  background-color: #FFD166; 
  color: #333;
  font-weight: bold;
  cursor: pointer;
}

#cart-btn:hover {
  background-color: #FF914D;
  color: #fff; 
}

/*Carousel*/
.carousel {
  margin-bottom: 20px;
  margin-top: 80px;
  background-color: #f8f1e7;
  border-radius: 12px;
  overflow: hidden;
  border: 1px solid #ccc;
  min-height: 450px;
}

.carousel .carousel-item {
  min-height: 450px !important;
  height: 450px !important;
  position: relative;
  background-color: #f8f1e7;
}

.carousel-item img {
  height: 450px !important;
  width: 100% !important;
  object-fit: cover;
}

.carousel-caption {
  position: absolute;
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  z-index: 10;
  width: calc(100% - 40px);
  max-width: 760px;
  background: rgba(0, 0, 0, 0.48);
  color: #fff;
  border-radius: 10px;
  padding: 12px 16px;
  text-align: center;
  display: block !important;
  user-select: none;
}

.carousel-caption .carousel-text {
  color: #fff;
  margin: 0 0 8px;
  font-size: 1.3rem;
  font-weight: 700;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
  filter: invert(1);
}


.carousel-caption .carousel-text {
  color: #070707;
  margin: 0 0 8px;
  font-size: 1.3rem;
  font-weight: 700;
}

.carousel-caption .btn {
  color: #090909;
  border-color: #ffc107;
  background-color: #ffc107;
}

.carousel-control-prev-icon,
.carousel-control-next-icon {
  filter: invert(1);
}
.carousel-caption .carousel-text {
  color: #000000;
  margin: 0 0 8px;
  font-size: 1.2rem;
  font-weight: 700;
}

.carousel-caption .btn {
  font-weight: 700;
  background-color: #ff7a00;
  border-color: #ff7a00;
  color: #080808;
}

.carousel-caption .btn:hover {
  background-color: #e06a00;
  border-color: #e06a00;
}

.carousel-slide-placeholder {
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: #f8f1e7;
  color: #555;
  font-size: 1.1rem;
  font-style: italic;
  border: 2px dashed #ddd;
}

.carousel-text {
  color: #333;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  text-shadow: 0 0 8px rgba(255,255,255,0.7);
}

#carousel-text {
  text-align: center;
  margin-bottom: 20px;
}

#carousel-product,
#carousel-conatct {
  background-color: #eca173ff;
  border: 1px solid grey;
}




/*Product*/
.product-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  padding: 20px 40px;
  justify-content: center;
  align-items: flex-start;
  flex: 1;
  margin: 0; /* removed previous 20% margin per request */
}

.product-box {
  margin: 0;
  border: none;
  border-radius: 0;
  padding: 0;
  box-shadow: none;
}

@media (max-width: 768px) {
  .product-container {
    flex-direction: column;
    align-items: center;
    padding: 10px;
  }
  .product-card {
    width: 100%;
    max-width: 420px;
  }
}

#product-card {
  display: flex;
  flex-wrap: wrap;      
  gap: 20px;             
  justify-content: center; 
  padding: 0;
  width: 100%;
}

.product-card {
  background: #fff9dc;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        padding: 15px;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        width: 200px;
        margin-top: 10px;
}

.product-image {
  width: 100%;
  height: 150px;
  background-color: #f0f0f0;
  border-radius: 6px;
  overflow: hidden;
  margin-bottom: 8px;
  
}

.product-image img {
        width: 200px;
        height: 160px; /* fixed height */
        object-fit: cover;
        border-radius: 10px;
}

.product-name {
  font-size: 14px;
  font-weight: bold;
  color: #6B4226; 
  margin: 6px 0;
  min-height: 20px; 
}

.label-box {
  margin: 5px 0;
  font-size: 13px;
  color: #333;
}

.btn-group {
  display: flex;
  gap: 5px;
}

footer {
  background-color: #f8f9fa;
  color: #6c757d;
  padding: 15px 0;
  text-align: center;
  border-top: 1px solid #dee2e6;
  font-size: 0.95rem;
}

footer a {
  color: #0d6efd;
  text-decoration: none;
}

footer a:hover {
  text-decoration: underline;
  margin-top: 8px;
}

.add-cart, .buy-now {
  flex: 1;
  padding: 6px;
  border: none;
  border-radius: 6px;
  font-size: 13px;
  font-weight: bold;
  cursor: pointer;
}

.add-cart {
  background-color: #3A7D44;
  color: #fff;
}
.add-cart:hover {
  background-color: #2d6034;
  color: #fff;
}

.buy-now {
  background-color: #D95D39;
  color: #fff;
}
.buy-now:hover {
  background-color: #c1512f;
  color: #fff;
}

/*modal*/

.content-wrapper {
  display: flex;
  gap: 20px;
  width:100px;
}

.modal-details, .delivery-section {
  flex: 1;
  padding: 10px;
}


#modal-content {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  background-color: #FFF8E7;
  border: 2px solid #9d6ea9ff;
  border-radius: 10px;
  padding: 20px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.3);
  z-index: 1000;
  display: none;
  width: 90%;
  max-width: 800px;
}

#modal-content.show {
  display: flex;
  gap: 20px;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0,0,0,0.5);
  display: none;
  z-index: 999;
}

.modal-overlay.show {
  display: block;
}

.modal-details {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.modal-details h2 {
  color: #6B4226;
  margin: 0 0 15px 0;
  font-size: 18px;
}

.modal-details label {
  display: block;
  margin: 10px 0 10px 0;
  font-weight: bold;
  color: #333;
  font-size: 16px;
}

.modal-details input[type=number] {
  width: auto;
  padding: 0;
  margin: 0;
  border: none;
  background: transparent;
  font-weight: bold;
  font-size: 16px;
  cursor: text;
}

.modal-buttons {
  display: flex;
  gap: 10px;
  margin-top: 15px;
  width: 100%;
}

#modal-content input[type=number] {
  border: 1px solid #ccc;
}

input[type=submit], #cancel-btn {
  flex: 1;
  padding: 12px;
  border: none;
  border-radius: 6px;
  font-weight: bold;
  font-size: 16px;
  cursor: pointer;
  transition: 0.3s;
  min-width: 120px;
  min-height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
}

input[type=submit] {
  background-color: #3A7D44;
  color: white;
}

input[type=submit]:hover {
  background-color: #2d6034;
}

#cancel-btn {
  background-color: #D95D39;
  color: white;
}

#cancel-btn:hover {
  background-color: #c1512f;
}

.modal-image {
  width: 200px;
  height: 200px;
  background-color: #f0f0f0;
  border-radius: 6px;
  overflow: hidden;
  flex-shrink: 0;
  border: 2px solid #ddd;
}

.modal-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.exit {
  margin-left: 20px;
}

/*delivery details */
.delivery-section input[type="text"], .delivery-section input[type="number"] {
  background-color: transparent;
  border: none;
  border-bottom: 2px solid #9d6ea9ff;
  padding: 8px 0;
  outline: none;
  width: 100%;
  color: #333;
  font-size: 14px;
}

.delivery-section input[type="text"]:focus,
.delivery-section input[type="number"]:focus {
  border-bottom: 2px solid #FFD166;
  background-color: rgba(255, 209, 102, 0.1);
}

.delivery-section label {
  display: block;
  margin-bottom: 15px;
  color: #333;
  font-size: 14px; 
}

footer {
        background-color: #fff9dc;
        padding: 15px 20px;
        text-align: center;
        margin-top: auto;
        box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
        bottom: 0;
        width: 100%;
        box-sizing: border-box;
    }
    </style>
</head>
<body>
    <!--
    <header>
        <div id="nav-bar">
            <div id="logo">Juana's Kitchenette</div>
            <nav>
                <ul>
                    <li><a href="product_page.php">Products</a></li>
                    <li><a href="About Us.html">About Us</a></li>
                    <li><a href="Contact Us.html">Contact Us</a></li>
                </ul>
                <div id="nav-actions">
                    <input type="search" id="search-bar" placeholder="Search">
                    <button id="search-btn">Search</button>
                    <button id="cart-btn">🛒</button>
                </div>
            </nav>
        </div>
    </header>
    -->
    <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="image.jpg" class="d-block w-100" alt="Carousel Slide 1">
            <div class="container">
              <div class="carousel-caption text-start">
                <p class="carousel-text" id="carousel-text">"Masarap na pagkain, abot-kayang presyo."</p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="image.jpg" class="d-block w-100" alt="Carousel Slide 2">
            <div class="container">
              <div class="carousel-caption text-center">
                <p class="carousel-text">"Lahat ng produkto ay fresh at laging handa para sa inyo."</p>
                <p><a class="btn btn-lg btn-primary" id="carousel-product" href="product_page.php">Tingnan ang Produkto</a></p>
              </div>
            </div>
          </div>
          <div class="carousel-item">
            <img src="image.jpg" class="d-block w-100" alt="Carousel Slide 3">
            <div class="container">
              <div class="carousel-caption text-end">
                <p class="carousel-text">"May tanong? Kami ay laging handang tumulong."</p>
                <p><a class="btn btn-lg btn-primary" href="Contact Us.html" id="carousel-conatct">Kontakin Kami</a></p>
              </div>
            </div>
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>

    <div class="product-container">
    <?php
    include "connect.php";
    
    $sql = "SELECT * FROM product";
    $result = $conn->query(query: $sql);
    $displayCount = 0;
    
        if ($result->num_rows > 0) {
        while($product = $result->fetch_assoc()) {
            $displayCount++;
            if ($displayCount > 5) {
                break;
            }
    ?>

    <div class="product-box">
        <div class="product-card">
            <!--IMAGE HOLDER-->
            <div class="product-image">
                <img src="show-image.php?id=<?php echo $product['product_id']; ?>" alt="Product Image">
            </div>

            <!--PRODUCT NAME-->
            <div class="product-name">
                <strong><?php echo $product['product_name']; ?></strong>
            </div>

            <!--PRICE LABEL-->
            <div class="label">
                <strong>Price: </strong> ₱<?php echo number_format($product['price'], 2); ?> 
            </div>

            <!--STOCKS LABEL-->
            <div class="label">
                <strong>Stocks: </strong> <?php echo $product['stock']; ?>
            </div>

            <!--BUTTONS-->
            <div class="btn-group">
                <button class="add-cart" onclick="addToCart(<?php echo $product ['product_id']; ?>)">
                    Add to Cart
                </button> 
            
                <button class="buy-now" 
                    onclick="buyNow(<?php echo $product ['product_id']; ?>,
                    '<?php echo addslashes(string: $product['product_name']); ?>',
                    <?php echo $product ['price']; ?>,
                    <?php echo $product['stock']; ?>
                    )">
                    Buy Now
                </button>
            </div>
        </div>
    </div>

    <?php
        }
    } else {
        echo "<p>No products available.<?p>";
    }
    $conn->close();
    ?>

    <form method="post" action="item.php">
      <div id="modal-overlay" class="modal-overlay">
        
      </div>
      <div id="modal-content">
        <div class="modal-image"> <span><img src="" alt="Product Image" id="modal-image"></span> </div>
        <div class="content-wrapper">
          <div class="modal-details">
            <input type="hidden" name="product_id" id="product_id">
            <h2 id="name"></h2>
            <div>
              <label>Price: <span id="price"></span></label>
            </div>
            <div>
              <label>Stocks: <span id="stocks"></span></label>
            </div>
            <div>
              <label>Quantity: <input type="number" name="total_order" id="total_order" min="1" style="border: none; background: transparent; font-weight: bold; width: auto; padding: 5px;"></label>
            </div>
            <div>
              <label>Total Price: <span id="total_price"></span></label>
            </div>
          </div>

          <div class="delivery-section">
            <div>
              <label><strong>Delivery Details</strong></label>
            </div>
            <div>
              <label>Customer's Name: <input type="text" name="customers-name" id="customers_name" required></label>
            </div>
            <div>
              <label>Address: <input type="text" name="customers-address" id="address" required></label>
            </div>
            <div>
              <label>Contact Number: <input type="text" name="customers-contact" id="contact_no" required></label>
            </div>

            <div class="modal-buttons">
              <input type="submit" value="Place Order" id="place-order" onclick="placeOrder(event)">
              <button type="button" id="cancel-btn">Cancel</button>
            </div>
          </div>
          </div>
      </div>
    </form>
</div>
<footer>2026 &copy . All Rights Reserved.</footer>
</body>

<script>
  let currentPrice = 0;

  function formatPrice(price) {
    return "₱" + price.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  }

  function buyNow(id, name, price, stocks) {
    currentPrice = price;

    document.getElementById("product_id").value = id;
    document.getElementById("name").innerText = name;
    document.getElementById("price").innerText = formatPrice(price);
    document.getElementById("stocks").innerText = stocks;
    /*document.getElementById("customers_name").innerText = customers_name;
    document.getElementById("address").innerText = address;
    document.getElementById("contact_no").innerText = contact_no;*/
    
    document.getElementById("modal-image").src = 
    "show-image.php?id=" + id;

    document.getElementById("total_order").value = 1;
    updateTotal();

    document.getElementById("modal-content").classList.add('show');
    document.getElementById("modal-overlay").classList.add('show');
  }

  function updateTotal() {
    let quantity = document.getElementById("total_order").value;
    let total = currentPrice * quantity;

    document.getElementById("total_price").innerText = formatPrice(total);

    document.getElementById("total_order").addEventListener("input", updateTotal);
  }

  function placeOrder(event) {
    event.preventDefault();
    document.querySelector('form').submit();
  }

  function resetModal() {
    // Clear delivery details
    document.getElementById("customers_name").value = '';
    document.getElementById("address").value = '';
    document.getElementById("contact_no").value = '';
    document.getElementById("total_order").value = 1;
    
    // Hide modal
    document.getElementById("modal-content").classList.remove('show');
    document.getElementById("modal-overlay").classList.remove('show');
  }

  document.getElementById("cancel-btn").addEventListener('click', resetModal);

  document.getElementById("modal-overlay").addEventListener('click', resetModal);

</script>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>