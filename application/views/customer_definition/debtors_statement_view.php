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
  <title>Debtor statement of accounts</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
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
  <?php echo heading('Statement of account',3); ?>
<div style="overflow-x:auto;">
	<table>
		<tr>
<th>Customer name</th>
<th>TIN number</th>
<th>VRN number</th>
<th>Address</th>
<th>Invoice No.</th>
<th>Date</th>
<th>Invoice amount</th>
<th>Paid amount</th>
<th>Due amount</th>
<th>Time stamp</th>
<th>Location</th>
		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
     foreach($debtslist as $key =>$value){
     	echo "<tr>
     	<td>".$value['buyer_name']."</td>
     	<td>".$value['buyer_tin']."</td>
      <td>".$value['buyer_vrn']."</td>
     	<td>".$value['buyer_address']."</td>
     	<td>".$value['invoice']."</td>
     	<td>".$value['sale_date']."</td>
     	<td>".$value['salessum']."</td>
      <td>".$value['amountpaid']."</td>
      <td>".$value['due']."</td>
      <td>".$value['stamp']."</td>
      <td>".$value['location']."</td>
     	</tr>";
     }
     ?>
     </table>
     <?php
     echo '<br/>';
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "*******STATEMENT SUMMARY*****";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td>';
echo "Total Invoices Amount (Vat Inclusive) : ". number_format(($this->session->userdata('invoiceamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>';     echo '<td>';
echo "Total Paid Amount (Vat Inclusive) : ". number_format(($this->session->userdata('amountpaid')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>';     echo '<td>';
echo "Due / Outstanding Amount  : ".number_format($this->session->userdata('due'),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
   
echo '</table>';
     ?>
</div>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
