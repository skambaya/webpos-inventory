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
  <title>Receivable report | by date | by employee | All | all</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>
      <div class="text-center">
       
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
  <?php echo heading('Receivable report',3); print_r($this->session->userdata('dates'));  ?>
  <div style="overflow-x:auto;">
  <table>
    <tr>
<th>date</th>
<th style="text-align: center;">reason</th>
<th>received/recorded by</th>
<th style="text-align: center;">invoice Number</th>
<th style="text-align: center;">comment/ref#</th>
<th style="text-align: center;">amount</th>
<th>receiving location</th>
    </tr>
     <?php
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td>".$value['date']."</td>
      <td>".$value['reason']."</td>
      <td>".$value['cashier']."</td>
      <td style=text-align:left>".$value['reference']."  ".'<a href="/webpos/pos/invoicing/debt_view/'.$value['reference'].'">'.'View'. '</a>'. "</td> 
      <td>".$value['comment']."</td>
      <td style='text-align: right;'>".number_format($value['amount'],2)."</td>
      <td>".$value['branch']."</td>
      </tr>";
     }
     ?>
     </table>
   </div>
     <?php
     echo '<br/>';
     echo '<table >';
 echo '<tr>';     echo '<td class="summary">';
echo "*******SUMMARY FOR THE PERIOD*****";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td class="summary">';
echo "Total Amount Colleted : ". number_format(($this->session->userdata('receivedamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';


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
