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
  <title>Proforma report | by date | all</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>
      <div class="text-center">
        <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>
      </div>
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
  <?php echo heading('Proforma report',3); print_r($this->session->userdata('dates'));  ?>
  <table>
    <tr>
<th>Proforma date</th>
<th>Buyer tin</th>
<th>Buyer name</th>
<th>Buyer address</th>
<th>Proforma No.</th>
<th>Proforma amount</th>
<th>location</th>
    </tr>
     <?php
     foreach($saleslist as $key =>$value){
 
      echo "<tr>
      <td>".$value['sale_date']."</td>
      <td>".$value['buyer_tin']."</td>
      <td>".$value['buyer_name']."</td>
      <td>".$value['buyer_address']."</td>
      <td style=text-align:left>".$value['invoice']."  ".'<a href="/webpos/pos/invoicing/prof_view/'.$value['invoice'].'">'.'View'. '</a>'. "</td> 
      <td>".$value['salessum']."</td>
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

     echo '<tr>';     echo '<td>';
echo "Total Invoices Amount (Vat Inclusive) : ". ($this->session->userdata('p_total')) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td>';
echo "Paid Invoices Amount        : ". ($this->session->userdata('amountpaid')) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td>';
echo "Due Invoice Amount          : ". ($this->session->userdata('due')) ." Tshs";
echo '</td>'; echo '</tr>';
 echo '<tr>';     echo '<td  style=text-align:left>';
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
