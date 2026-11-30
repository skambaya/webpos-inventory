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
  <title>Product movement report display</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <style>
  	
  </style>
</head>
<body>

<!-- Navigation Bar -->
<div class="simple_navbar" id="simple_myTopnav">
<tr><td><a href='<?php echo base_url().'customers/login/log_out/'?>'>Log Out</a></td><td>&nbsp&nbsp&nbsp</td><td><a href='<?php echo base_url().'user/Login/'?>'>Home</a></td></tr>
	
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
  <?php //print_r($this->session->userdata('smenu'));  ?>
  <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>

</div>

<!-- Content Section -->
<div class="container">
	<?php echo heading('Stock movement',3) ?>
<div style="overflow-x:auto;">
<p><br/>
<input type="button" value="Refresh list">
	<table>
		<tr>
<th>code</th>
<th>Product name</th>
<th>deleted</th>
<th>sold</th>
<th>purchased</th>
<th>adjusted</th>
<th>in</th>
<th>out</th>
<th>returned</th>
<th>Notes</th>
<th>stock</th>
<th>cashier</th>
<th>date</th>
<th>location</th>

		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
      
     foreach($productlist as $key =>$value){
    
     	echo "<tr>
      <td>".$value['barcode']."</td>
     	<td>".$value['description']."</td> 
      <td>".$value['deleted']."</td>
     	<td>".$value['sold']."</td>
     	<td>".$value['purchased']."</td>
     	<td>".$value['adjusted']."</td>
      <td>".$value['productin']."</td>
      <td>".$value['productout']."</td>
      <td>".$value['returned']."</td>      
      <td>".$value['comment']."</td>
      <td>".$value['stock']."</td>
     	<td>".$value['cashier']."</td>
      <td>".$value['tr_date']."</td>
      <td>".$value['location']."</td>

     	</tr>";
     
    }
     ?>
     </table>
</div>


    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
