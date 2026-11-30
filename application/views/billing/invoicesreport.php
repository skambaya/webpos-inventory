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
 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  <script>
    function clearForm(){
      document.getElementById('userdefinition').reset();
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
     <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <title>Payment/supplier reports</title>
  
</head>
<body>

<!-- Navigation Bar -->

<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>

  <?php print_r($this->session->userdata('smenu'));  ?>
</div>

<!-- Content Section -->
<div class="container">
  Creditor/Supllier reports
  <form id="bydate" name="bydate" method="post" action="<?php echo base_url().'purchasing/purchase_activity/creditors_by_date'; ?>">
   <label for="image"><b>View By Date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
     <input type="submit" value="View By Range"><?php echo br(2); ?>

  </form>
    <hr>
<br>
  <form id="bytin" name="bytin" method="post" action="<?php echo base_url().'purchasing/purchase_activity/creditors_by_date_by_supplier'; ?>">
    <label for="image"><b>View by supplier by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="s_name" id="s_name" placeholder="Supplier name or Tin" required> <input type="submit" value="View By Supplier By Date" ><?php echo br(2); ?>
  </form>
    <hr>
<br>
  
  <form id="bystatus" name="bystatus" method="post" action="<?php echo base_url().'purchasing/purchase_activity/creditors_by_date_by_status'; ?>">
    <label for="image"><b>View by status by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <select required id="status" name="status">
  <option value="">-- Select status --</option>
  <option value="due =">PAID</option>
    <option value="due >">UNPAID</option>
</select>
    <input type="submit" value="View By status By Date"><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="viewall" name="viewall" method="post" action="<?php echo base_url()."purchasing/purchase_activity/list_all_creditors/" ?>">
    <label for="image"><b>View all</b></label>
    <input type="text" name="all" id="all" value="All"  placeholder="View all products" required> <input type="submit" value="View All">
    
  </form>
     </table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive