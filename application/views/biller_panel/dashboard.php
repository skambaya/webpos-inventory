<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html>
<head>
  <script language="javascript">
/* Toggle between adding and removing the "responsive" class to navbar when the user clicks on the icon */
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "navbar") {
    x.className += " responsive";
  } else {
    x.className = "navbar";
  }
}
</script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'billing_buyer.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'navigation.css'?>">
  <title>Webpos Inventory System</title>
  
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar" id="myNavbar">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
	<?php print_r($this->session->userdata('smenu'));  ?>  

</div>

<!-- Content Section -->
<div class="container">
  <h1>WebPos Inventory Management and invoicing system-Biller/Cashier</h1>
  <p>Welcome biller--Shopping cart</p>
</div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
