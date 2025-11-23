<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="stylepanier.css">
    <title>Votre Panier</title>
  


</head>
<body  class="">
    
<div class="home">
    
    
        <div class="navbar">
            <img src="images/logo.png" class="logo">
            </div>
        <nav>
            <ul>
             
                <li><a href="home.html">Home</a></li>
                <li><a href="">New area</a></li>
                <li><a href="characters.html">New characters</a></li>
                <li><a href="">Version information</a></li>
                <li><a href="merchandise.php">merchandise</a></li>
                <li><a href="features.html">Games features</a></li>
                
                <li><a href="">Other events</a></li>
            </ul>
        </nav>
        <ul>
            <li><a href="login.html" id="lg">Log in</a></li>
        </ul>
        </div>
        
        <section>

    <div class="content">
        <div class="ycart">
    <h1>Your cart</h1>
    </div>
<?php
if (empty($_SESSION['cart'])) {
    echo'<div class="ycart" id="vide">';
    echo "<p class='empty'>Votre panier est vide.</p>";
    echo'</div>';
} else {
    foreach ($_SESSION['cart'] as $index => $item) {
        if (is_array($item)) {
            echo "<div class='cart-item'>
                    <img src='" . htmlspecialchars($item['image']) . "' alt='" . htmlspecialchars($item['name']) . "'>
                    <div class='cart-info'>
                        <strong>" . htmlspecialchars($item['name']) . "</strong>
                        <p>Prix: $" . htmlspecialchars($item['price']) . "</p>
                    </div>
                    <form method='post' action='delete.php'>
                        <input type='hidden' name='index' value='" . $index . "'>
                        <button type='submit' class='delete'>delete</button>
                    </form>
                  </div>";
        }
    }
}
?>
</div>
</div>
</section>
       
        
    

  

</body>
</html>