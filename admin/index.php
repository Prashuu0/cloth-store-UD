<?php
session_start();
$conn = new mysqli("localhost","root","","urbandrip");
if(isset($_GET['add_cart'])){
    $product_id = $_GET['add_cart'];
    $user_id = $_SESSION['user_id'] ?? 0;
    if($user_id){
        $check = $conn->query("SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
        if($check->num_rows > 0){
            $conn->query("UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
        } else {
            $conn->query("INSERT INTO cart(user_id,product_id,quantity) VALUES('$user_id','$product_id',1)");
        }
        header("Location:index.php");
    } else { header("Location:login.php"); }
}
if(isset($_GET['add_wishlist'])){
    $product_id = $_GET['add_wishlist'];
    $user_id = $_SESSION['user_id'] ?? 0;
    if($user_id){
        $check = $conn->query("SELECT * FROM wishlist WHERE user_id='$user_id' AND product_id='$product_id'");
        if($check->num_rows == 0){
            $conn->query("INSERT INTO wishlist(user_id,product_id) VALUES('$user_id','$product_id')");
        }
        header("Location:index.php");
    } else { header("Location:login.php"); }
}

$products = [
["White Shirt",799,"r.jpeg"],["Brown Shirt",899,"slide1.jpeg"],["Silver Shirt",999,"slide2.jpeg"],
["Shirt B",699,"b.jpeg"],["T-Shirt A",599,"a.jpeg"],["Denim Shirt",1099,"d.jpeg"],
["Iron Man Shirt",1299,"e.jpeg"],["Pink Shirt",699,"f.jpeg"],["Brownish Shirt",799,"h.jpeg"],
["Classic Trouser",999,"i.jpeg"],["Black Trouser",1099,"j.jpeg"],["Cargo Pants",899,"k.jpeg"],
["California White Shirt",799,"m.jpeg"],["Brown Cutting Trouser",899,"n.jpeg"],["Black Pants",999,"o.jpeg"],
["Cream Pants",899,"p.jpeg"],["Silver Pants",1099,"q.jpeg"],["Black T-Shirt",699,"r.jpeg"],
["White Pants",799,"s.jpeg"],["Impressive Trousers",1299,"t.jpeg"],["Hoody",1499,"hoody.jpeg"],
["Red T-Shirt",699,"red.jpeg"],["White T-Shirt",699,"white.jpeg"],["Crazy Shirt",899,"crazy.jpeg"]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Urban Drip | Streetwear</title>
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body{margin:0;font-family:'Poppins',sans-serif; background:#0a0a0a; color:white; transition:0.3s;}
.navbar{display:flex; justify-content:space-between; align-items:center; padding:15px 40px; background:rgba(0,0,0,0.8); position:sticky; top:0; z-index:1000;}
.logo-area img{width:60px; height:60px;} .logo-area h1{color:red; margin-left:10px; font-size:28px;}
.nav-links a{color:white; text-decoration:none; margin-left:20px; font-weight:500; position:relative;}
.nav-links a:hover::after{width:100%;}
.nav-links a::after{content:""; position:absolute; bottom:-5px; left:0; width:0%; height:2px; background:red; transition:0.3s;}


.slider{position:relative; width:100%; height:400px; overflow:hidden;}
.slider img{width:100%; height:100%; object-fit:cover; position:absolute; opacity:0; transition:1s;}
.slider img.active{opacity:1;}
.hero-text{position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); text-align:center; color:white; text-shadow:0 0 20px red;}
.hero-text h1{font-size:48px;} .hero-text p{font-size:18px; margin-top:10px;}
.hero-text a{padding:12px 25px; background:red; color:white; border-radius:25px; text-decoration:none; display:inline-block; margin-top:15px; font-weight:bold; transition:0.3s;}
.hero-text a:hover{background:#FFD700; color:black;}


.product-grid{display:grid; grid-template-columns:repeat(auto-fit,minmax(350px,1fr)); gap:25px; padding:0 40px 50px 40px;}
.product-card{display:flex; background:rgba(255,255,255,0.05); backdrop-filter:blur(12px); border-radius:15px; transition:0.3s;}
.product-card img{width:200px; height:200px; object-fit:cover; border-radius:12px; margin:15px;}
.product-info{flex:1; padding:15px; display:flex; flex-direction:column; justify-content:space-between;}
.product-info h3{color:white; margin:0; font-size:20px;}
.product-info .price{color:red; font-weight:bold; font-size:18px; margin:10px 0;}
.product-info .btn-group{display:flex; gap:15px;}
.product-info .btn-group a{flex:1; text-decoration:none; padding:10px; border-radius:8px; font-weight:bold; text-align:center; transition:0.3s;}
.cart-btn{background:#FF4500; color:white;} .wishlist-btn{background:#1E90FF; color:white;}
.cart-btn:hover{background:#FFD700; color:black;} .wishlist-btn:hover{background:#FF6347; color:white;}


.footer{background:black; padding:40px; text-align:center; border-top:2px solid red;}
.footer a{margin:0 10px; color:white; text-decoration:none; font-weight:bold;}


body.light-mode{background:#f5f5f5; color:#222;}
body.light-mode .navbar{background:white; border-bottom:2px solid #ddd;}
body.light-mode .product-card{background:white; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
body.light-mode .hero-text{color:#222;}


@media(max-width:900px){.product-card{flex-direction:column; align-items:center;}.product-card img{width:80%; height:auto;}}
</style>
</head>
<body>


<header class="navbar">
<div class="logo-area"><h1>Urban Drip</h1></div>
<div class="nav-links">
<a href="index.php">Home</a>
<a href="#latest-drops">Latest Drops</a>
<a href="wishlist.php">Wishlist</a>
<a href="cart.php">Bag</a>
<a href="orders.php">Orders</a>
<a href="contact.php">Contact</a>
<?php if(isset($_SESSION['user_name'])){ ?>
<span style="color:white; margin-left:10px;"><?php echo $_SESSION['user_name']; ?></span>
<a href="logout.php">Logout</a>
<?php } else { ?>
<a href="login.php">Login</a>
<a href="register.php">Register</a>
<?php } ?>
<button id="themeToggle"></button>
</div>
</header>


<section class="slider">
<img src="images/slide1.jpeg" class="active">
<img src="images/slide2.jpeg">
<img src="images/slide3.jpeg">
<div class="hero-text">
<h1>Streetwear That Defines You</h1>
<p>Premium Urban Fashion for Your Lifestyle</p>
<a href="#latest-drops">Shop Now</a>
</div>
</section>


<section id="latest-drops">
<h2 style="text-align:center;color:red;margin-bottom:30px;font-size:36px;">Latest Drops</h2>
<div class="product-grid">
<?php foreach($products as $key=>$prod){ ?>
<div class="product-card">
<img src="images/<?php echo $prod[2]; ?>" alt="<?php echo $prod[0]; ?>">
<div class="product-info">
<h3><?php echo $prod[0]; ?></h3>
<p class="price">₹<?php echo $prod[1]; ?></p>
<div class="btn-group">
<a href="?add_cart=<?php echo $key; ?>" class="cart-btn"><i class="fa fa-shopping-cart"></i> Add to Bag</a>
<a href="?add_wishlist=<?php echo $key; ?>" class="wishlist-btn"><i class="fa fa-heart"></i> Wishlist</a>
</div>
</div>
</div>
<?php } ?>
</div>
</section>


<footer class="footer">
<p>© 2026 Urban Drip | Premium Streetwear Fashion</p>
<div>
<a href="#"><i class="fab fa-instagram"></i> Instagram</a>
<a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
<a href="#"><i class="fas fa-envelope"></i> Gmail</a>
</div>
</footer>

<script>
const toggle = document.getElementById("themeToggle");
if(localStorage.getItem("theme")==="light"){document.body.classList.add("light-mode"); toggle.textContent="";}
toggle.onclick=function(){
    document.body.classList.toggle("light-mode");
    if(document.body.classList.contains("light-mode")){ localStorage.setItem("theme","light"); toggle.textContent=""; }
    else{ localStorage.setItem("theme","dark"); toggle.textContent=""; }
}
let slides = document.querySelectorAll(".slider img"), idx=0;
function changeSlide(){slides[idx].classList.remove("active"); idx=(idx+1)%slides.length; slides[idx].classList.add("active");}
setInterval(changeSlide,4000);
</script>

</body>
</html>