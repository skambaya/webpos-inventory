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
  <title>Stock report display</title>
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
	<?php echo heading('Stock',3) ?>
<div style="overflow-x:auto;">
  <form action="/webpos/products/login/filter_like_product_normal/" method="POST">
    <label>Filter by product name containing...</label><input type="text" name="txtfilter" class="txtfilter" autocomplete="OFF">
    <input type="submit" class="btn-filter" name="filternow" value="filter items">
  </form>
<p><br/>
<input type="button" value="Refresh list">
	<table>
		<tr>
<th>product name</th>
<th>barcode</th>
<th>description</th>
<th>category</th>
<th>vat group</th>
<th>stock</th>
<th>selling price</th>
<th>total price</th>
<th>expiry date</th>
<th>batch no.</th>
<th>status</th>
<th>location</th>

		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
      
     foreach($productlist as $key =>$value){
     $sum=0;
     $sum += $value['buying_price'];
    //echo $sum;

     	if($value['status']==1){
     		$activity="Active";
     	}
     	else{
     		$activity="Inactive";
     	}
     	if($value['tax']==1){
     		$vat="18%";
     	}
     	elseif($value['tax']==3){
     		$vat="0%";
     	}
     	else{
     		$vat="EXEMPT";
     	}
     	echo "<tr>
     	<td>".$value['productname']."</td> 
      <td>".$value['barcode']."</td>
     	<td>".$value['description']."</td>
     	<td>".$value['category']."</td>
     	<td>".$vat."</td>
     	<td>".number_format($value['stock'],2)."</td>
     	<td>".number_format($value['selling_price'],2)."</td>
      <td>".number_format($value['selling_price']*$value['stock'],2)."</td>
     	<td>".$value['expiry']."</td>
      <td>".$value['batch']."</td>
     	<td>".$activity."</td>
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
