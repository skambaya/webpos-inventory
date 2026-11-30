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
  <title>Company Definition</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
	
  <!--<h3>POS Functions</h3>
  <a href="#">Point of sale</a>
  <a href="#">Invoices</a>  s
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
      <h1>Company Definition</h1>
      <form id="branchdefinition" action="<?php echo base_url().'setting/Setting/save_company/' ?>" method="post">
        <?php echo heading('Modify company','3','class="blue"'); ?>
        <label for="name">Company name:  </label>
        <input type="text" id="company_name" name="company_name" value="<?php print_r($settingslist[0]['company']); ?>" placeholder="Enter your company_name name" required>
        <label for="name">Company tin:</label>
        <input type="text" id="company_tin" name="company_tin" value="<?php print_r($settingslist[0]['tin']); ?>" placeholder="Enter your company tin" required>
        <label for="name">Company vrn:</label>
        <input type="text" id="company_vrn" name="company_vrn" value="<?php print_r($settingslist[0]['vrn']); ?>" placeholder="Enter your company vrn " required>
        <label for="limit">Company address:</label>
        <input type="text" id="company_address" name="company_address" value="<?php print_r($settingslist[0]['address']); ?>" placeholder="Enter your company_address address" required>
        <label for="printer">Telephone:</label>
        <input type="text" id="company_telephone" name="company_telephone" value="<?php print_r($settingslist[0]['telephone']); ?>" placeholder="Enter your company telephone" required>

        <label for="printer">City:</label>
        <input type="text" id="company_city" name="company_city" value="<?php print_r($settingslist[0]['city']); ?>" placeholder="Enter your company city" required>

        <label for="printer">Box:</label>
        <input type="text" id="company_box" name="company_box" value="<?php print_r($settingslist[0]['box']); ?>" placeholder="Enter your company box" required>

        <label for="printer">Bank details:</label>
        <input type="text" id="company_bank" name="company_bank" value="<?php print_r($settingslist[0]['bank_details']); ?>" placeholder="Enter your company bank details" required>

        <label for="printer">Footer note:</label>
        <input type="text" id="company_footer" name="company_footer" value="<?php print_r($settingslist[0]['footer_note']); ?>" placeholder="Enter your company footer note" required>


        <label for="printer">VFD Authentication Token:</label>
        <input type="text" id="bearer" name="bearer"  placeholder="Bearer is hidden for security">

        <label for="printer">VFD Active Business:</label>
        <input type="text" id="active_business" name="active_business"  placeholder="Active business is hidden for security">

        <label for="printer">VFD Api url:</label>
        <input type="text" id="vfd_api_url" name="vfd_api_url" value="<?php print_r($settingslist[0]['vfd_api_url']); ?>"  placeholder="Api url">

        <input type="submit" value="Register/Save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'">
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
