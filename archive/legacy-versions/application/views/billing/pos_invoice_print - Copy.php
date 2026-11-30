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
  <title>Invoice</title>
  <link rel="stylesheet"  media="print" type="text/css" href="<?php echo base_url().'/assets/pos_order_print.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body onload="window.print()">

<!-- Navigation Bar -->

<!-- Content Section -->
<div class="text-center">
<a href="/webpos/pos/posinvoicing/"> &larr; &nbsp; &nbsp;</a>
        <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>
      </div>
<div class="container">
  <?php echo heading('INVOICE',1); print_r($this->session->userdata('dates'));  ?>
  <br><br>
   <!--<div class="invoice_logo"><img src="<?php echo base_url().'invoice_logo.jpg'?>" alt="logo"></div>-->
  <br>
   
     <?php 
     echo "<div id='invoice_header'>";
    echo "<table class='inv_header'>";
     echo "<tr><td class='invoice_headerline'>".($this->session->userdata('company'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>".($this->session->userdata('address'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>".($this->session->userdata('city'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>".($this->session->userdata('box'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>"."TEL : ".($this->session->userdata('telephone'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>"."TIN : ".($this->session->userdata('tin'))."</td></tr>";
     echo "<tr><td class='invoice_headerline'>"."VRN : ".($this->session->userdata('vrn'))."</td></tr>";
     
     echo "</table>";

     echo "</div>";
     echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
      ?>
    
    
    <br><br>
    <table>
      <?php
    
     echo "<tr><td  style=text-align:left>"."INVOICE NO: ".($this->session->userdata('curr_inv_no'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."INVOICE DATE :".($this->session->userdata('sale_date'))."</td></tr>"; 
     echo "<tr><td  style=text-align:left>"."TRANSACTION NO: ".($this->session->userdata('sale_id'))."</td></tr>";
      //echo "<tr><td  style=text-align:left>"." ".($this->session->userdata('lpo'))."</td></tr>"; 
    //echo "<tr><td style=text-align:left>"." ".($this->session->userdata('paytype'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
     ?>
    </table>

    <br><br>
    <table class="customer_header">
      <?php 
     echo "<tr><td style=text-align:left>".heading('Invoice To  :   ',4)."</td></tr>";
     echo "<tr><td style=text-align:left>"."Name : ".($this->session->userdata('c_name'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."Address : ".($this->session->userdata('c_address'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."TIN : ".($this->session->userdata('c_tin'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."VRN : ".($this->session->userdata('c_vrn'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
 <br><br>
    <table>
       <tr>Items
<!--<td class='thead' style=text-align:left>No</td>
<td class='thead' style=text-align:left>Description</td></tr>
<tr><td class='thead' style=text-align:left>Price</td>
<td class='thead' style=text-align:left>Qty</td>
<td class='thead' style=text-align:left>Amount</td>-->
    </tr>
      <?php
      $sn=1;
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td  class='items' style=text-align:left>".$sn." . ".$value['description']."</td></tr>
      <tr><td  class='items' style=text-align:justify; >".$value['selling_price']."&nbsp&nbsp * ".$value['quantity']."&nbsp&nbsp&nbsp =>&nbsp ".$value['amount']."</td></tr>";
      $sn++;
     }
     ?>
     </table>
     <?php
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "INVOICE BREAKDOWN SUMMARY   ";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "Total Amount : ". number_format(($this->session->userdata('salestotalamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left class="summary">';
echo "Tax Amount     : ". number_format(($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left class="summary">';
echo "Items Sold          : ".number_format( ($this->session->userdata('totalitemssold')),2) ." Units";
echo '</td>'; echo '</tr>';
echo '</table>';
echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "<!--Goods Collected/Delivered by : -->". ($this->session->userdata(''));
echo '</td>'; echo '</tr>';
     ?>


<table class="table_bg">
     <?PHP
     echo '<tr>';     echo '<td  style=text-align:left>';
echo "Prepared by : ".($this->session->userdata('cashier'))."<br>"; 
      echo '</td>'; echo '</tr>';
       echo '<tr>';     echo '<td  style=text-align:left>';
echo "Location : ".($this->session->userdata('invoice_location'))."<br>"; 
      echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td  style=text-align:left>';
echo ($this->session->userdata('stamp'));
echo '</td>'; echo '</tr>';

echo '<tr>';      
echo '<td class="spacer">';  
   
echo '</td>'; 
echo '</tr>'; 

echo '<tr class="signature">'; 
echo '<td  style=text-align:left>';
echo " ...................................................";
echo '</td>';

echo '<td  style=text-align:right>';
echo " ...................................................";
echo '</td>'; echo '</tr>';

echo '</br>';echo '</br>';

echo '<tr>';    
echo '<td  style=text-align:left>';
echo " CUSTOMER SIGNATURE";
echo '</td>';
echo '<td  style=text-align:right>';
echo " OFFICIAL SIGNATURE & STAMP";
echo '</td>'; echo '</tr>';

echo '<tr class="bank_details">'; 
echo '<div class="bank_details">'; 
echo ($this->session->userdata('bank_details'));
echo '</div>';
echo '</tr>';



echo '<tr class="tagline">';
echo '<div class="tagline">'; 
echo ($this->session->userdata('footer_note'));
echo '</div>';
echo '</tr>';
     ?>
</table>
<div class="stamp"><img src="<?php echo base_url().'stamp.jpg'?>" alt="logo"></div>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
