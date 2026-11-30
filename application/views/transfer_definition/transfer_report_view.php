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
  <title>Stock transfered report | by date | by item  | by category | all</title>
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
  <?php echo heading('Stock Transfered report',3); print_r($this->session->userdata('dates'));  ?>
  <div style="overflow-x:auto;">
  <table>
    <tr>
<td>barcode</td>
<td>description</td>
<td>quantity</td>
<td>transfer id</td>
<td>transfer date</td>
<td>cashier</td>
<td>from branch</td>
<td>to branch</td>
<td>time stamp</td>
<td>comment</td>
    </tr>
     <?php
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td>".$value['quantity']."</td>
      <td>".$value['transfer_id']."</td>
      <td>".$value['transfer_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['from_branch']."</td>
      <td>".$value['to_branch']."</td>
      <td>".$value['stamp']."</td>
      <td>".$value['comment']."</td>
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
echo '<tr>'; echo '<td>';
echo "Total Items Transfered          : ". ($this->session->userdata('totalitemssold')) ." Units";
echo '</td>'; echo '</tr>';
 echo '<tr>';     echo '<td  style=text-align:left>';
echo "Current Location/Branch : ".($this->session->userdata('slocation'))."<br>"; 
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
