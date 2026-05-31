<?php
include "db.php";

$success="";

if(isset($_POST['send_message']))
{

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts(name,email,message)
VALUES('$name','$email','$message')";

if($conn->query($sql)==TRUE)
{
$success="Message Sent Successfully!";
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Contact - NanPower</title>

<style>

body{
font-family:Arial;
margin:0;
background:#f4f4f4;
}

/* NAVBAR */

header{
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 80px;
background:#f6f8f5;
box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

.logo-img{
height:70px;
width:auto;
margin-right: 10px;
}

nav a{
margin:0 15px;
text-decoration:none;
color:#333;
font-weight:500;
}
nav a:hover{
color:#19b84a;
}
nav a.active{
color:#19b84a;
font-weight:bold;
border-bottom:2px solid #19b84a;
}

.nav-btn{
border:2px solid #19b84a;
padding:10px 18px;
border-radius:8px;
color:#19b84a;
text-decoration:none;
}

.nav-btn:hover{
background:#19b84a;
color:white;
}

/* HERO */

.hero{
background:#dfead9;
padding:100px 80px;
}

.hero h1{
color:#19b84a;
font-size:48px;
}

/* CONTACT SECTION */

.contact-container{
display:flex;
gap:60px;
padding:80px;
background:white;
}

/* LEFT */

.contact-left{
width:40%;
}

.contact-left h2{
color:#19b84a;
font-size:34px;
}

.contact-left p{
color:#555;
line-height:1.6;
}

.info{
margin-top:30px;
}

.info strong{
color:#19b84a;
}

/* RIGHT FORM */

.contact-form{
width:60%;
}

.contact-form label{
display:block;
margin-top:20px;
}

.contact-form input,
.contact-form textarea{
width:100%;
padding:12px;
margin-top:5px;
border:1px solid #ccc;
border-radius:5px;
}

.contact-form button{
margin-top:25px;
padding:12px 30px;
background:#19b84a;
color:white;
border:none;
border-radius:5px;
font-size:16px;
cursor:pointer;
}

/* SUCCESS */

.success{
background:#d4edda;
color:#155724;
padding:15px;
margin-bottom:20px;
border-radius:5px;
}

/* FOOTER */

footer{
background:#0c1b2a;
color:white;
padding:50px 0;
margin-top:80px;
}

.footer-container{
display:flex;
gap:40px;
flex-wrap:wrap;
}

.footer-col{
flex:1;
padding-left: 40px;
}

.footer-col h3{
margin-bottom:15px;
}

.footer-col ul{
list-style:none;
padding:20px;
}

.footer-col ul li{
margin-bottom:8px;
}

.footer-col ul li a{
color:#ddd;
text-decoration:none;
}

.footer-bottom{
text-align:center;
margin-top:30px;
border-top:1px solid rgba(255,255,255,0.2);
padding-top:20px;
font-size:14px;
}

</style>

</head>

<body>

<!-- NAVBAR -->

<header>

<div class="logo">
    <img src="logo.png" alt="NanPower Logo" class="logo-img">
</div>

<nav>

<a href="index.html">Home</a>
<a href="about.html">About</a>
<a href="offerings.html">Products</a>
<a href="contact.php">Contact</a>

</nav>

<a class="nav-btn" href="admin_auth.html">Login/Register</a>

</header>


<!-- HERO -->

<section class="hero">

<h1>Get in touch with us</h1>

</section>


<!-- CONTACT -->

<section class="contact-container">


<div class="contact-left">

<h2>Speak to our experts at your convenience</h2>

<p>
Have questions or need a customized energy solution?
Our team is ready to help you with reliable, scalable
and smart power systems.
</p>

<div class="info">
<strong>ADDRESS:</strong><br>
6th Floor, House #320, Road #21, Mohakhali DOHS, Dhaka
</div>

<div class="info">
<strong>PHONE:</strong><br>
01711994524
</div>

<div class="info">
<strong>EMAIL:</strong><br>
info@nanpower.com
</div>

</div>


<div class="contact-form">

<?php
if($success!="")
{
echo "<div class='success'>$success</div>";
}
?>

<form method="POST">

<label>Full Name *</label>
<input type="text" name="name" required>

<label>Email *</label>
<input type="email" name="email" required>

<label>Message *</label>
<textarea name="message" rows="6" required></textarea>

<button type="submit" name="send_message">
Send Message
</button>

</form>

</div>

</section>

<!-- FOOTER -->

<footer>

<div class="container footer-container">

<div class="footer-col">
<h3>Nanpower</h3>
<p>
Delivering advanced inverter and energy storage technology for homes and industries.
</p>
</div>

<div class="footer-col">
<h3>Quick Links</h3>
<ul>
<li><a href="index.html">Home</a></li>
<li><a href="offerings.html">Products</a></li>
<li><a href="about.html">About</a></li>
<li><a href="contact.php">Contact</a></li>
</ul>
</div>

<div class="footer-col">
<h3>Contact</h3>
<p>Email: info@nanpower.com</p>
<p>Phone: 01711994524</p>
<p>Address: 6th Floor, House #320, Road #21, Mohakhali DOHS, Dhaka</p>
</div>

</div>

<div class="footer-bottom">
© 2026 Nanpower Energy. All rights reserved.
</div>

</footer>

</body>
</html>