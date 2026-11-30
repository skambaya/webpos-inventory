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
  <title>Statement of accounts reports</title>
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
  <form id="bydate" name="bydate" method="post" action="<?php echo base_url()."customers/login/debtor_statement_by_date_by_location/"; ?>" target="_blank">Statement of accounts report: 
    <label for="image"><b>View by date By Location</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="location" id="location" placeholder="Location /Branch" required> 
     <input type="submit" value="View By Range By Location"><?php echo br(2); ?>
  </form>
	<form id="bybarcode" name="bybarcode" method="post" action="<?php echo base_url()."customers/login/debtor_statement_by_date_by_tin/"; ?>" target="_blank">
    <label for="image"><b>View by TIN by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="tinno" id="tinno" placeholder="Customer TIN" required> <input type="submit" value="View By Tin By Date" ><?php echo br(2); ?>
  </form> 
  
  <form id="all" name="all" method="post" action="<?php echo base_url()."customers/login/debtor_full_statement/"; ?>" target="_blank">
    <label for="image"><b>View All customers as statement fo all locations</b></label><?php echo br(2); ?>
    <input type="submit" value="View All"><?php echo br(2); ?>
  </form>
 
     </table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
