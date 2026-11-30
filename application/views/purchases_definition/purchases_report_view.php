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
  <title>Purchases report | by date | by item  | by category | all</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>
      <div class="text-center">
        <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>
      </div>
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
  <?php echo heading('Purchases report',3); print_r($this->session->userdata('dates'));  ?>
   <button onclick="toggleTable()">Show/Hide list</button>

<script>
function toggleTable() {
  const table = document.getElementById('list');
  table.style.display = (table.style.display === 'none') ? 'table' : 'none';
}
</script>
  <table id="list" style="display: none";>
    <tr>
<th>barcode</th>
<th>description</th>
<th>selling price</th>
<th>quantity</th>
<th>buying price</th>
<th>tax</th>
<th>vat amount</th>
<th>amount</th>
<th>purchase id</th>
<th>purchase date</th>
<th>cashier</th>
<th>supplier name</th>
<th>supplier tin</th>
<th>lpo</th>
<th>pay type</th>
<th>location</th>
    </tr>
     <?php
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td>".number_format($value['selling_price'],2)."</td>
      <td>".number_format($value['quantity'],2)."</td>
      <td>".number_format($value['buying_price'],2)."</td>
      <td>".$value['tax']."</td>
      <td>".number_format($value['vat_amount'],2)."</td>
      <td>".number_format($value['amount'],2)."</td>
      <td>".$value['p_id']."</td>
      <td>".$value['p_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['s_name']."</td>
      <td>".$value['s_tin']."</td>
      <td>".$value['lpo']."</td>
      <td>".$value['paytype']."</td>
      <td>".$value['location']."</td>
      </tr>";
     }
     ?>
     </table>
     <?php
     echo '<br/>';
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "*******SUMMARY FOR THE PERIOD*****";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td class="summary">';
echo "Total Amount  : ". number_format(($this->session->userdata('salestotalamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td class="summary">';
echo "Total Tax Amount    : ". number_format(($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td class="summary">';
echo "Total Items Purchased          : ". number_format(($this->session->userdata('totalitemssold')),0) ." Units";
echo '</td>'; echo '</tr>';
 echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "Location : ".($this->session->userdata('slocation'))."<br>"; 
      echo '</td>'; echo '</tr>';
echo '</table>';
     ?>
    </div>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
