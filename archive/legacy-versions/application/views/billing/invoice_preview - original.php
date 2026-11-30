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
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/invoice.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

<!-- Navigation Bar -->

<!-- Content Section -->
<div class="text-center">
<a href="/webpos/pos/cashsales/"> &larr; &nbsp; &nbsp;&nbsp; &nbsp;</a>
<a href="/webpos/pos/cashsales/preview_invoice"><class="btn btn-primary" id="print-btn">Print/Save</a>
</div>
<div class="container">
  <?php echo heading('Invoice',3); print_r($this->session->userdata('dates'));  ?>
  <div class="invoice_logo"><img src="<?php echo base_url().'invoice_logo.jpg'?>" alt="logo"></div>
  <br>
  <table class="receipt_header">
   
     <?php 
     echo "<tr><td>".($this->session->userdata('company'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('address'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('city'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('box'))."</td></tr>";
     echo "<tr><td>"."TEL : ".($this->session->userdata('telephone'))."</td></tr>";
     echo "<tr><td>"."TIN : ".($this->session->userdata('tin'))."</td></tr>";
     echo "<tr><td>"."VRN : ".($this->session->userdata('vrn'))."</td></tr>";
     echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
    <br><br>
    <table>
      <?php
    echo "<tr><td  style=text-align:left>"."LPO NO: ".($this->session->userdata('lpo'))."</td></tr>"; 
     echo "<tr><td  style=text-align:left>"."INVOICE NO: ".$this->session->userdata('curr_inv_no')."</td></tr>";
     echo "<tr><td style=text-align:left>"."PAYMENT TYPE: ".($this->session->userdata('paytype'))."</td></tr>";  
     echo "<tr><td style=text-align:left>"."DATE :".($this->session->userdata('sale_date'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
     ?>
    </table>

    <br><br>
    <table class="customer_header">
      <?php 
     echo "<tr><td style=text-align:left>".heading('Invoice To  :   ',4)."</td></tr>";
     echo "<tr><td style=text-align:left>"."Name : ".($this->session->userdata('c_name')).""."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."Address : ".($this->session->userdata('c_address'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."TIN : ".($this->session->userdata('c_tin'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."VRN : ".($this->session->userdata('c_vrn'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
 <br><br>
    <table>
       <tr>
<td style=text-align:left>No</td>
<td style=text-align:left>Description</td>
<td style=text-align:left>Price</td>
<td style=text-align:left>Qty</td>
<td style=text-align:left>Amount</td>
    </tr>
       <?php
      $sn=1;
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td> $sn.</td>
      <td style=text-align:left>".$value['description']."</td>
      <td style=text-align:left>".$value['selling_price']."</td>
      <td style=text-align:left>".$value['quantity']."</td>
      <td style=text-align:left>".$value['amount']."</td>
      </tr>";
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
echo "Tax Amount     : ".number_format( ($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left class="summary">';
echo "Items Sold           : ".number_format( ($this->session->userdata('totalitemssold')),2) ." Units";
echo '</td>'; echo '</tr>';
echo '</table>';
echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "<!--Goods Collected/Delivered by : -->". ($this->session->userdata(''));
echo '</td>'; echo '</tr>';
     ?>
<br>

<table class="table_bg">
     <?PHP
     echo '<tr>';     echo '<td  style=text-align:left>';
print_r("Served by : ".($this->session->userdata('sname'))."<br>"); 
      echo '</td>'; echo '</tr>';
       echo '<tr>';     echo '<td  style=text-align:left>';
echo "Location : ".($this->session->userdata('slocation'))."<br>"; 
      echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td  style=text-align:left>';
echo ($this->session->userdata('stamp'));
echo '</td>'; echo '</tr>';

echo '<tr>';     echo '<td  style=text-align:left>';
echo "Delivered by : ". $this->session->userdata('collected_by');
echo '</td>'; echo '</tr>';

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

echo '<div class="footer_line">'; 
echo '<tr class="footer_bg">';    echo '<td  style=text-align:center class="footer_bg">';
echo ($this->session->userdata('bank_details'));
echo '</td>'; echo '</tr>';

echo '<tr class="footer_bg">';     echo '<td class="footer_bg"  style=text-align:center class="footer_bg">';
echo ($this->session->userdata('footer_note'));
echo '</td>'; echo '</tr>';
echo '</div>';
     ?>
</table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
