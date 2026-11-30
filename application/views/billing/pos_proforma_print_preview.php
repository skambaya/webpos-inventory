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
<a href="../invoicing/proforma"> &larr; &nbsp; &nbsp;&nbsp; &nbsp;</a>
  <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>
  <a href="<?php echo site_url().'pos/cashsales/pos_preview_proforma_for_printing';?>">&nbsp&nbsp&nbsp&nbsp Pos Print/Save</a>
      </div>
<div class="container">
 <div align="center"> <?php echo heading('Proforma Invoice',2); print_r($this->session->userdata('dates'));  ?></div>
  
   <!--<div class="invoice_logo">-->
  <br>
     <?php 
     echo "<div class='invoice_header' align='center'>";
     echo $this->session->userdata('company')."</br>";
     echo $this->session->userdata('address')."</br>";
     echo $this->session->userdata('city')."</br>";
     echo $this->session->userdata('box')."</br>";
     echo $this->session->userdata('telephone')."</br>";
     echo "TIN : ".($this->session->userdata('tin'))."</br>";
     echo "VRN : ".($this->session->userdata('vrn'))."</br>";
     
     echo "</div>";

      ?>
  
    
    <br><br>
 
      <?php
      echo "<div class='invoice-number'>";
     echo "INVOICE NO   : ".($this->session->userdata('curr_inv_no'))."</br>"; 
     echo "INVOICE DATE : ".($this->session->userdata('sale_date'))."</br>"; 
      //echo "<tr><td  style=text-align:left>"." ".($this->session->userdata('lpo'))."</td></tr>"; 
      echo "</div>";
     ?>
   

    <br>

      <?php 
      echo "<div class='customer-details'>";
     echo "Invoice To: "."</br>";
     echo "Name : ".($this->session->userdata('c_name'))."</br>"; 
     echo "Address : ".($this->session->userdata('c_address'))."</br>"; 
     echo "TIN : ".($this->session->userdata('c_tin'))."</br>"; 
     echo "VRN : ".($this->session->userdata('c_vrn'))."</br>"; 
      echo "<hr></hr>";
     echo "</div>";
      ?>

 <br>  
   
<!--<td class='thead' style=text-align:left>No</td>
<td class='thead' style=text-align:left>Description</td></tr>
<tr><td class='thead' style=text-align:left>Price</td>
<td class='thead' style=text-align:left>Qty</td>
<td class='thead' style=text-align:left>Amount</td>-->
  
      <?php
      echo "<div class='item-list'>";
      $sn=1;
     foreach($saleslist as $key =>$value){
      $amount_vat_exl=($value['amount']-$value['vat_amount']);
      $item_price_vat_exl=($value['amount']-$value['vat_amount'])/$value['quantity']; 

       echo $sn.". ";
       echo $value['description']."</br>";
       echo "<table>";
       echo "<tr>";
       echo "<td class='price' align='left'>";
       echo number_format($item_price_vat_exl,2);
       echo "</td>";

       echo "<td class='qty' align='left'>";
       echo $value['quantity'];
       echo "</td>";

       echo "<td class='amount' align='right'>";
       echo number_format($amount_vat_exl,2);
       echo "</td>";

       echo "</tr>";
       echo "</table>";
       echo "<hr></hr>";
      $sn++;
     }
     echo "</div>";
echo "*Product prices are exclusive of VAT";
     ?>
 
     <?php
echo "<hr> ";
echo "Proforma summary";
 echo "<div class='summary'>";
 echo "Net Tshs: ".  number_format(($this->session->userdata('salestotalamount'))-($this->session->userdata('salesvatamount')),2);
 echo '<br/>';
 echo "Tax Tshs&nbsp&nbsp&nbsp:&nbsp". number_format(($this->session->userdata('salesvatamount')),2);
echo '<br/>';
echo "Total Tshs: ". number_format(($this->session->userdata('salestotalamount')),2);
echo '<br/>';
echo "Items Quoted          : ".number_format( ($this->session->userdata('totalitemssold')),2) ." Units";
echo '<br/>';
echo '<br/>';
echo "<!--Goods Collected/Delivered by : -->". ($this->session->userdata(''));
echo "</div>";
     ?>

     <?PHP
      echo "<div class='prepared'>";
echo "Prepared by : ".($this->session->userdata('cashier'))."<br>"; 
echo "Location : ".($this->session->userdata('slocation'))."<br>"."<p>"; 

echo "</div>";

echo '<div class="bank_details">'; 
echo "Bank details"."<br>";
echo ($this->session->userdata('bank_details'));
echo '</div>'."</br>";


echo '<div class="tagline">'; 
echo ($this->session->userdata('footer_note'));
echo '<br/>';
echo '<br/>';
echo "----------End of proforma--------";
echo '<br/>';
echo "";
echo '<br/>';
echo "";
echo '<br/>';
echo '</div>';

     ?>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
