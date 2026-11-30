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
  <script>
    function clearForm(){
      document.getElementById('userdefinition').reset();
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Customer Definition</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>
<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
	
  <!--<h3>POS Functions</h3>
  <a href="#">Point of sale</a>
  <a href="#">Invoices</a>  
  <a href="#">Purchase entry</a>
  <a href="#">Goods return</a>
  <a href="#">Manage products</a>
  <a href="#">Manage customers</a>
  <h3>Report functions</h3>
  <a href="#">Sales report</a>
  <a href="#">Purchases report</a>
  <a href="#">Stock report</a>
  <h3>Day End Processes</h3>
  <a href="#">Banking</a>
  <a href="#">Day-End</a>
  <h3>System settings</h3>
  <a href="#">Printer settings</a>
  <a href="#">Security settings</a>
  <a href="#">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>
</div>

<!-- Content Section -->
<div class="container">
      <h1>Customers Definition</h1>
      <form id="find" name="find" method="post" action="<?php echo base_url().'customers/login/find_customer/'?>">
      <label for="pid">Search Customer</label>
      <input type="text" id="tin" name="tin" placeholder="Enter customer TIN" required>
      <input type="submit" value="Find customer by Tin number">
      <?php echo br(2); ?>
      <?php echo '<hr>'; ?>
      <?php echo br(3); ?>
    </form>
      <form id="customerdefinition" action="<?php echo base_url().'customers/login/save_customer/' ?>" method="post">
        <?php echo heading('Create a new customer','3','class="blue"'); ?>
        <label for="customername">Customer Name:</label>
        <input type="text" id="customername" name="customername" value="<?php echo $this->session->userdata('name');?>" placeholder="Customer name" required>
        <label for="tin">TIN number:</label>
        <input type="text" id="tin" name="tin" placeholder="Customer TIN" value="<?php echo $this->session->userdata('tin'); ?>" required>
        <label for="vrn">VRN number:</label>
        <input type="text" id="vrn" name="vrn" value="<?php echo $this->session->userdata('vrn');?>" placeholder="Customer VRN">
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo $this->session->userdata('address');?>" placeholder="Customer address" required>
        <label for="telephone">Customer telephone:</label>
        <input type="text" id="telephone" name="telephone" value="<?php echo $this->session->userdata('telephone');?>" placeholder="Customer telephone" required>
        <label for="status">Customer status:</label>
        <select required id="status" name="status">
  <option value="">-- Select Customer status --</option>
  <option value="1">Active</option>
    <option value="0">InActive</option>
</select>

        <input type="submit" value="Register/Save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'">
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
