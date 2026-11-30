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
      document.getElementById('payexpense').reset();
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Receive payment</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

	<?php

foreach($saleslist as $key =>$value){

}


?>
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
      <h1>Payment details</h1>
      <?php echo "Due /Invoice amount: "; ?>
      <?php print_r($this->session->userdata('due_details')['due']);   ?>
      <form id="receivepay" action="<?php echo base_url().'pos/invoicing/receive_payment' ?>" method="post">
        <br/>
             <br>
        <?php echo heading( "Receive Payment for an invoice" ,'3','class="blue"'); ?>
        <label for="details">Invoice number:</label>
        <input type="text" id="invoice" name="invoice" placeholder="Invoice No" value="<?php print_r($this->session->userdata('due_details')['invoice']);   ?>"  required readonly>

        <label for="amount">Amount:</label><br/>
        <input type="number" id="amount" name="amount" placeholder="Total amount paid" value="<?php print_r($this->session->userdata('due_details')['due']);   ?>"  required>
         <br/><br/>
        <label for="amount">This is payment for invoice No:</label><br/>

        <input type="text" id="comment" name="comment" placeholder="Invoice No" value="<?php print_r($this->session->userdata('due_details')['invoice']);   ?>"  required readonly>
        <label for="date">Date:</label>
        <input type="date" id="date" name="date"  placeholder="Date of issue" required> <?php echo br(2); ?>
        <label for="paidby">Received by: <?php echo $this->session->userdata('sname')."  , Location : ".$value['location'];?></label><?php echo br(2); ?>
        <input type="submit" value="Save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'">
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
