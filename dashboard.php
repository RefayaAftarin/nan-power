<?php
session_start();
include "db.php";

if(!isset($_SESSION['staff_id'])){
header("Location: admin_auth.html");
exit();
}

$staff_id = $_SESSION['staff_id'];

$message_sql = "SELECT COUNT(*) as total FROM contacts";
$message_result = $conn->query($message_sql);
$message_data = $message_result->fetch_assoc();
$total_messages = $message_data['total'];

$product_sql = "SELECT COUNT(*) as total FROM products";
$product_result = $conn->query($product_sql);
$product_data = $product_result->fetch_assoc();
$total_products = $product_data['total'];

$recent_sql = "SELECT name,email,message,created_at FROM contacts ORDER BY id DESC LIMIT 5";
$recent_messages = $conn->query($recent_sql);
?>

<!DOCTYPE html>
<html>

<head>

<title>NanPower Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f7f9;
}

.sidebar{
height:100vh;
background:#e8f3e3;
color:black;
padding:20px;
}

.logo-img {
height: 70px;
width:auto;
margin-right: 0px;
}


.sidebar h3{
margin-bottom:30px;
}

.sidebar a{
display:block;
color:#157e2c;
text-decoration:none;
margin:10px ;
font-weight:bold
}

.card{
border:none;
border-radius:10px;
}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar">

<!-- <h3>NanPower</h3> -->
<img src="logo.png" alt="NanPower Logo" class="logo-img">

<a href="dashboard.php">Dashboard</a>
<a href="offerings.html">Products</a>
<a href="messages.php">Messages</a>
<a href="logout.php">Logout</a>

</div>

<div class="col-md-10 p-4">

<h2>Admin Dashboard</h2>

<div class="row mt-4">

<div class="col-md-6">
<div class="card shadow p-4">

<h5>Total Messages</h5>
<h2><?php echo $total_messages; ?></h2>

</div>
</div>

<div class="col-md-6">
<div class="card shadow p-4">

<h5>Total Products</h5>
<h2><?php echo $total_products; ?></h2>

</div>
</div>

</div>

<div class="mt-5">

<h4>Recent Messages</h4>

<table class="table table-bordered mt-3">

<tr>
<th>Name</th>
<th>Email</th>
<th>Message</th>
<th>Date</th>
</tr>

<?php
while($row = $recent_messages->fetch_assoc()){
?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['created_at']; ?></td>
</tr>

<?php } ?>

</table>

</div>

</div>

</div>

</div>

</body>

</html>