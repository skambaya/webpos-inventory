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
  <title>Profit and loss ledger</title>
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
	<?php echo heading('Profit and loss',3); print_r($this->session->userdata('dates')); ?>
   <button onclick="toggleTable()">Show/Hide list</button>

<script>
function toggleTable() {
  const table = document.getElementById('list');
  table.style.display = (table.style.display === 'none') ? 'table' : 'none';
}
</script>
	<div style="overflow-x:auto;"><table  id="list" style="display: none";>
		<tr>
<th>Date of transaction</th>
<th>Particulars</th>
<th>Dr</th>
<th>Cr</th>
<th>Reported by</th>
<th>Location</th>
		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
     foreach($pllist as $key =>$value){
     	     	echo "<tr>
      <td>".$value['trdate']."</td>
     	<td>".$value['particulars']."</td>
     	<td>".number_format($value['dr'],2)."</td>
     	<td>".number_format($value['cr'],2)."</td>
     	<td>".$value['cashier']."</td>
      <td>".$value['location']."</td>
     	</tr>";
     }
     ?>
     </table>
</div>
<?php
     echo '<br/>';
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "*******SUMMARY FOR THE PERIOD*****";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td style="font-size: 16px; font-weight: bold;">';
echo "Total DR : ". number_format(($this->session->userdata('totaldr')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td style="font-size: 16px; font-weight: bold;">';
echo "Total CR : ". number_format(($this->session->userdata('totalcr')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '</table>';
     ?>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
