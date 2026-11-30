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
  <title>Proforma Invoice</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/invoice.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

<!-- Navigation Bar -->

<!-- Content Section -->

<div class="text-center">
<a href="<?php echo site_url().'pos/invoicing/proforma';?>">&larr; &nbsp; &nbsp;&nbsp; &nbsp;</a>
  <a href="<?php echo site_url().'pos/cashsales/preview_proforma_for_printing';?>">&nbsp&nbsp Print/Save</a>
   <a href="<?php echo site_url().'pos/cashsales/pos_preview_proforma_for_printing';?>">&nbsp&nbsp&nbsp&nbsp Pos Print/Save</a>
</div>
<div class="container">
  <?php echo heading('Proforma Invoice',1); print_r($this->session->userdata('dates'));  ?>
  <div class="invoice_logo"><img src="<?php echo base_url().'invoice_logo.jpg'?>" alt="logo" style="border:none; outline:none;"></div>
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
    "<tr><td  style=text-align:left>"."INVOICE NO: ".($this->session->userdata('curr_inv_no'))."</td></tr>"; 
    echo "<tr><td style=text-align:left>"."PROFORMA NO: ".($this->session->userdata('sale_id')).""."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."PROFORMA DATE :".($this->session->userdata('sale_date'))."</td></tr>"; 
      //echo "<tr><td  style=text-align:left>"." ".($this->session->userdata('lpo'))."</td></tr>"; 
    //echo "<tr><td style=text-align:left>"." ".($this->session->userdata('paytype'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
     ?>
    </table>

    <br><br>
    <table class="customer_header">
      <?php 
     echo "<tr><td style=text-align:left>".heading('Proforma to  :   ',4)."</td></tr>";
     echo "<tr><td style=text-align:left>"."Name : ".($this->session->userdata('c_name')).""."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."Address : ".($this->session->userdata('c_address'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."TIN : ".($this->session->userdata('c_tin'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."VRN : ".($this->session->userdata('c_vrn'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
 <br><br>
    <table  class='items'>
       <tr>
<td class='thead' style=text-align:left>No</td>
<td class='thead' style=text-align:left>Description</td>
<td class='thead' style=text-align:left>Price</td>
<td class='thead' style=text-align:left>Qty</td>
<td class='thead' style=text-align:left>Amount</td>
    </tr>
       <?php
      $sn=1;
     foreach($saleslist as $key =>$value){
      $amount_vat_exl=($value['amount']-$value['vat_amount']);
      $item_price_vat_exl=($value['amount']-$value['vat_amount'])/$value['quantity']; 
  
      

       echo "<tr>
      <td class='items'> $sn.</td>
      <td class='items' style=text-align:left>".$value['description']."</td>
      <td class='items' style=text-align:left>".number_format($item_price_vat_exl,2)."</td>
      <td class='items' style=text-align:left>".$value['quantity']."</td>
      <td class='items' style=text-align:left>".number_format($amount_vat_exl,2)."</td>
      </tr>";
      $sn++;
     }
     ?>
     </table>
     <?php
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "PRODUCT PRICES ARE EXCLUSIVE OF VAT ";
echo '</td>'; echo '</tr>';

 echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "Net Total : ". number_format(($this->session->userdata('salestotalamount'))-($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>'; echo '<td  style=text-align:left class="summary">';
echo "Tax Amount     : ".number_format( ($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

     echo '<tr>';     echo '<td  style=text-align:left class="summary">';
echo "Total vat incl : ". number_format(($this->session->userdata('salestotalamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>'; echo '<td  style=text-align:left class="summary">';
echo "Items Quoted           : ".number_format( ($this->session->userdata('totalitemssold')),2) ." Units";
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
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
