

<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['add'])) {
    if (isset($_POST['name'], $_POST['price'], $_POST['image'])) {
        $product = [
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'image' => $_POST['image']
        ];
        $_SESSION['cart'][] = $product;
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Boutique Genshin Impact</title>
    <link rel="stylesheet" href="">
  <style>
    .features {
    position: relative;
    min-height: 100vh;   
    width: 100%;         
    background-size: cover;
    background-position: center;
    box-sizing: border-box;
    background-repeat: no-repeat;
    margin-top: 0;
    
}

.navbar {
    width: 100%;
    height: 15vh;
    margin: auto;
    display: flex;
    align-items: center;
}



.logo{
    width: 130px;
    cursor: pointer;
    top: 18px;
    position: absolute;
    left: 40px;
    overflow: hidden;
}
nav{
    justify-content: space-between;
    top: 20px;
    position: absolute;
    left: 10%;
}
nav ul li{
    display: inline-block;
    list-style: none;
    margin: 0px 20px;
}
li, a,button{
    font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    font-weight: 500;
    font-size: 16px;
    color: #000000cb;
    text-decoration: none;
}
nav li a{
    transition: all 0.3s ease 0s;
    padding-right: 5px;
}
nav li a:hover{
    color: #b3a631e1;
    border-right: 1px solid rgb(180, 142, 95)
}
.bot{
    right: 10px;
    position: absolute;
    top: 25px;
}
#lg {
    background-color: #d75df0;
    border-radius: 100px;
    box-shadow: #5E5DF0 0 10px 20px -10px;
    color:  #FFFFFF;
    cursor: pointer;
    display: inline-block;
    font-family: CerebriSans-Regular,-apple-system,system-ui,Roboto,sans-serif;
    padding: 7px 20px;
    text-align: center;
    text-decoration: none;
    transition: all 250ms;
    border: 0;
    font-size: 16px;
    user-select: none;
    -webkit-user-select: none;
    touch-action: manipulation;
  }
  #lg{
      position: absolute;
      top: 28px;
      left: 1300px;
  }
  
  #lg:hover {
    box-shadow: rgba(106, 44, 187, 0.35) 0 -25px 18px -14px inset,rgba(142, 67, 240, 0.25) 0 1px 2px,rgba(171, 141, 211, 0.25) 0 2px 4px,rgba(136, 119, 199, 0.25) 0 4px 8px,rgba(84, 5, 231, 0.25) 0 8px 16px,rgba(144, 138, 155, 0.25) 0 16px 32px;
    transform: scale(1.05) rotate(-1deg);
  }
  .bgvideo {
    position: fixed;       
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;     
    pointer-events: none;  
    z-index: -1;           
}

@media(min-aspect-ratio:16/9){
    .bgvideo{
        width: 100%;
        height: auto;
    }
}
@media(min-aspect-ratio:16/9){
    .bgvideo{
        width: auto;
        height: 100%;
    }
}
.p {
    position: absolute;
    margin: 0;
    left: 30px;
    top: 110px;
    width: 650px;
    height: 500px;
}
#ureve{
    top: 0;
    background: url(images/pic1.jpg);
    animation: 20s even infinite;
    position: relative;
    width: 690px;
    height: 600px;
    background-repeat: no-repeat;
    animation: even 20s infinite;
    left: 5%;
    
}
@keyframes even{
    0%{
        background: url(images/p7\ \(4\).jpg);
    }
    25%{
        background: url(images/p7.jpg);
    }
    50%{
        background: url(images/p3.jpg);
    }
    75%{
        background: url(images/p4.jpg);
    }
    100%{
        background: url(images/p7\ \(5\).jpg);
    }
}
#ureve .urborder{
    position: relative;
    width: 720px;
    height: 640px;
    z-index: -1;
    left: -15px;
    top: -15px;
}
.products {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  padding: 40px;
  justify-items: center;
  margin-right: 680px;   
}
  .product {
    
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 20px;
    width: 300px;           
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  }
  
  .product img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
  }
  
  .product h3 {
    margin: 10px 0;
    font-size: 1.2rem;
  }
  
  .product p {
    font-weight: bold;
    color: #444;
    margin-bottom: 15px;
  }
  
 
.product button {
    background-image: url(images/wallpaper\ cute\ kawaii.jpg);
    color: rgb(0, 0, 0);
    border: none;
    padding: 10px 16px;
    margin: 5px;
    cursor: pointer;
    border-radius: 4px;
    font-size: 0.9rem;
    transition: all 0.3s ease;   
  }
  
  .product button:hover {
    background: #d996c5;         
    transform: scale(1.05);      
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
  }
  
  
  .product img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  
  .product img:hover {
    transform: scale(1.08);      
    box-shadow: 0 6px 16px rgba(0,0,0,0.3); 
  }
   
  .product button a {
    color: rgb(0, 0, 0);
    text-decoration: none;
  }
  .product-detail {
    display: none;
    background-image: url(images/wallpaper\ cute\ kawaii.jpg);
    padding: 50px;
    margin: 70px 40px;
     
    margin-top: 60px; 
    margin-left: 450px; 
    width: 600px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.detail-content {
  display: flex;
  gap: 50px;
  align-items: flex-start;
}

.detail-content img {
  max-width: 300px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.detail-info {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.detail-info h2 {
  font-size: 2rem;
  font-weight: 600;
  margin: 0;
  color: #444;
}

.detail-info p {
  font-size: 1rem;
  line-height: 1.6;
  margin: 0;
}

.detail-info label {
  font-weight: 600;
  margin-top: 10px;
}

#detail-qty {
  width: 80px;
  padding: 8px;
  font-size: 1rem;
  border: 1px solid rgb(203, 148, 220);
  border-radius: 6px;
}

.detail-info button {
  
  border: none;
  padding: 10px 20px;
  margin-top: 10px;
  border-radius: 6px;
  font-size: 1rem;
  cursor: pointer;
  transition: background 0.3s ease, transform 0.2s ease;
}

.detail-info button:hover {
  background: #93818f;
  transform: scale(1.05);
}
.shop-layout {
  display: flex;
  gap: 40px; 
  align-items: flex-start;
  
  padding: 40px;
}


#ureve {
  width: 690px;
  height: 600px;
  position: relative;
  animation: even 20s infinite;
}



  

.shop-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 40px;
}


        .products {
  
  
  gap: 10px;
  padding-top: 110px;
  padding-left: 50px;
  
  right: -600px;  
}


.product-detail {
    display: none;
    background-image: url(images/wallpaper\ cute\ kawaii.jpg);
    padding: -1000px;
    
      
    width: 600px;
  
}

        #cartBtn {
            position: fixed;
            top: 100px;
            right: 80px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            border-radius: 20px;
            cursor: pointer;
            z-index: 1000;
        }

        #cart {
            display: none;
            position: fixed;
            top: 160px;
            right: 80px;
            width: 250px;
            background: #f9f9f9;
            border: 1px solid #ccc;
            padding: 10px;
            z-index: 1000;
        }


#panbtn {
  all: unset;
  width: 100px;
  height: 30px;
  font-size: 16px;
  background: transparent;
  border: none;
  position: relative;
  color: #f0f0f0;
  cursor: pointer;
  z-index: 1;
  padding: 10px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  white-space: nowrap;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  margin-bottom: 30px;
  float: right;
  margin-right: 100px;
  font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
}

#panbtn::after,
#panbtn::before {
  content: '';
  position: absolute;
  bottom: 0;
  right: 0;
  z-index: -99999;
  transition: all .4s;
}

#panbtn::before {
  transform: translate(0%, 0%);
  width: 100%;
  height: 100%;
  background: pink;
  border-radius: 10px;
}

#panbtn::after {
  transform: translate(10px, 10px);
  width: 35px;
  height: 35px;
  background:  white;
  backdrop-filter: blur(5px);
  -webkit-backdrop-filter: blur(5px);
  border-radius: 50px;
}

#panbtn:hover::before {
  transform: translate(5%, 20%);
  width: 110%;
  height: 110%;
}

#panbtn:hover::after {
  border-radius: 10px;
  transform: translate(0, 0);
  width: 100%;
  height: 100%;
}

#panbtn:active::after {
  transition: 0s;
  transform: translate(0, 5%);
}
  </style>
    <script>
        
        function showDetail(button) {
  const product = button.parentElement;
  const img = product.querySelector("img").src;
  const name = product.querySelector("h3").innerText;
  const price = product.querySelector("p").innerText;
  const desc = product.querySelector(".desc")?.innerText || "No description available.";

  document.getElementById("detail-img").src = img;
  document.getElementById("detail-name").innerText = name;
  document.getElementById("detail-price").innerText = price;
  document.getElementById("detail-desc").innerText = desc;

  const detailBox = document.getElementById("product-detail");
  detailBox.style.display = "block";

  
  setTimeout(() => {
    detailBox.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }, 100); 
}


        function closeDetail() {
            document.getElementById("product-detail").style.display = "none";
        }
    </script>
</head>
<body class="features">
    <div class="vido">
        <video autoplay loop muted plays-inline class="bgvideo">
            <source src="video/yae-miko-genshin-impact-moewalls.com.mp4" type="video/mp4">
        </video>
        <Header class="h1">
            <div class="navbar">
                <img src="images/logo.png" class="logo">
            </div>
            <nav>
            
               
  <ul>
    <li><a href="home.html">Home</a></li>
    <li><a href="">New area</a></li>
    <li><a href="characters.html">New characters</a></li>
    <li><a href="">Version information</a></li>
    <li><a href="merchandise.php">Merchandise</a></li>
    <li><a href="features.html">Game features</a></li>
    <li><a href="">Other events</a></li>
  </ul>
</nav>

            <ul>
                <li><a href="login.html" id="lg">Log in</a></li>
            </ul>
        </Header>
    </div>

    
    <button id='panbtn'>
    <a href="panier.php">Panier</a>
    </button>
    

   
    

    
    
        
        <div id="ureve">
            <img src="images/border.png" class="urborder">
        </div>

        
        <div class="shop-content">
        <section class="products">
      <div class="product">
        <img src="images/p7 (4).jpg" alt="Nilou Mascot">
        <h3>Nilou Mascot</h3>
        <p>$25</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Nilou Mascot">
          <input type="hidden" name="price" value="25">
          <input type="hidden" name="image" value="images/p7 (4).jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
          <p class="desc" style="display:none;">Stylish, vibrant, perfect way to show off your hero!</p>
      </div>

      <div class="product">
        <img src="images/p7.jpg" alt="Necklace">
        <h3>Necklace</h3>
        <p>$45</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Necklace">
          <input type="hidden" name="price" value="45">
          <input type="hidden" name="image" value="images/p7.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">A sleek, high-quality necklace designed for fans.</p>
      </div>


      

      <div class="product">
        <img src="images/p3.jpg" alt="Character Chain">
        <h3>Genshin Character Chain</h3>
        <p>$20</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Character Chain">
          <input type="hidden" name="price" value="20">
          <input type="hidden" name="image" value="images/p3.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Stylish, vibrant, perfect way to show off your hero!</p>
      </div>

  
      <div class="product">
        <img src="images/p4.jpg" alt="Ganyu Decoration">
        <h3>Ganyu Desk Decoration</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Ganyu Decoration">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/p4.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Bring a touch of Teyvat magic to your workspace!</p>
      </div> 

      <div class="product">
        <img src="images/p7 (5).jpg" alt="Yelan Mascot">
        <h3>Yelan Mascot</h3>
        <p>$25</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Yelan Mascot">
          <input type="hidden" name="price" value="25">
          <input type="hidden" name="image" value="images/p7 (5).jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Cute, collectible mini figure to decorate your space!</p>
      </div> 

      <div class="product">
        <img src="images/p1.jpg" alt="Mini Bag">
        <h3>Mini Bag</h3>
        <p>$45</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Mini Bag">
          <input type="hidden" name="price" value="45">
          <input type="hidden" name="image" value="images/p1.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Compact and perfect for carrying essentials with style!</p>
      </div> 

      <div class="product">
        <img src="images/p11.jpg" alt="Hoodie">
        <h3>Hoodie</h3>
        <p>$20</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Hoodie">
          <input type="hidden" name="price" value="20">
          <input type="hidden" name="image" value="images/p11.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Made from soft cotton-blend fabric in crisp white. Cozy, stylish, and perfect for any fan!</p>
      </div> 



      <div class="product">
        <img src="images/p10.jpg" alt="T-Shirt">
        <h3>T-Shirt</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="T-Shirt">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/p10.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 





      <div class="product">
        <img src="images/keyc (1).jpg" alt="T-Shirt">
        <h3>key Chain</h3>
        <p>$10</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="key Chain">
          <input type="hidden" name="price" value="10">
          <input type="hidden" name="image" value="images/keyc (1).jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div>
      
      
      <div class="product">
        <img src="images/tshirt.jpg" alt="T-Shirt">
        <h3>T-Shirt</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="T-Shirt">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/tshirt.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 


      
      <div class="product">
        <img src="images/3ae4fa41-6698-4a63-9f56-a05d8b6a801c.jpg" alt="T-Shirt">
        <h3>necklace</h3>
        <p>$20</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="necklace">
          <input type="hidden" name="price" value="20">
          <input type="hidden" name="image" value="images/3ae4fa41-6698-4a63-9f56-a05d8b6a801c.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 


      
      <div class="product">
        <img src="images/tshirtb.jpg" alt="T-Shirt">
        <h3>T-Shirt</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="T-Shirt">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/tshirtb.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 



      
      <div class="product">
        <img src="images/cap.jpg" alt="T-Shirt">
        <h3>Hoodie</h3>
        <p>$25</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Hoodie">
          <input type="hidden" name="price" value="25">
          <input type="hidden" name="image" value="images/cap.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 


      
      <div class="product">
        <img src="images/dabdab.jpg" alt="T-Shirt">
        <h3>Mascot</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="Mascot">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/dabdab.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 




      
      <div class="product">
        <img src="images/sac.jpg" alt="T-Shirt">
        <h3>backpack</h3>
        <p>$15</p>
        <form method="post" action="merchandise.php">
          <input type="hidden" name="name" value="backpack">
          <input type="hidden" name="price" value="15">
          <input type="hidden" name="image" value="images/sac.jpg">
          <button type="submit" name="add">Add to Cart</button>
         
        </form>
        <button onclick="showDetail(this)">Details</button>
        <p class="desc" style="display:none;">Soft cotton fabric, comfortable and stylish. Perfect for showing off your favorite hero!</p>
      </div> 


                </section>

            <!-- Product detail -->
            <div id="product-detail" class="product-detail" style="display:none;">
                <div class="detail-content">
                    <img id="detail-img" src="" alt="">
                    <div class="detail-info">
                        <h2 id="detail-name"></h2>
                        <p id="detail-price"></p>
                        <p id="detail-desc"></p>
                        
                        <label for="detail-qty">Amount:</label>
                        <input type="number" id="detail-qty" min="1" value="1">
                        
                        <button id="detail-buy">Buy Now</button>
                        <button onclick="closeDetail()">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <?php
$conn = new mysqli("localhost", "root", "", "bdp");
$result = $conn->query("SELECT * FROM products");
while ($row = $result->fetch_assoc()) {
    echo "<div class='product'>
            <img src='{$row['image']}' alt='{$row['name']}'>
            <h3>{$row['name']}</h3>
            <p>\${$row['price']}</p>
            <form method='post' action='merchandise.php'>
                <input type='hidden' name='name' value='{$row['name']}'>
                <input type='hidden' name='price' value='{$row['price']}'>
                <input type='hidden' name='image' value='{$row['image']}'>
                <button type='submit' name='add'>Add to Cart</button>
            </form>
          </div>";
}
?>

</body>
</html>
