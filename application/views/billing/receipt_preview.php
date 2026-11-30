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
  <title>Cash Sale Receipt</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/order.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

<!-- Navigation Bar -->

<!-- Content Section -->
<div class="text-center">
<a href="/webpos/pos/cashsales/"> &larr; &nbsp; &nbsp;&nbsp; &nbsp;</a>
<a href="/webpos/pos/cashsales/preview_receipt"><class="btn btn-primary id="print-btn">Print/Save</a>
</div>
<div class="container">
  <div id="center_receipt" class="center_receipt" >
  <?php echo heading($this->session->userdata('title'),3); print_r($this->session->userdata('dates'));  ?>
  <br>
  <table class="receipt_header">
   
     <?php 
     echo "<tr><td>".($this->session->userdata('company'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('address'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('city'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('box'))."</td></tr>";
     echo "<tr><td>"."TEL :".($this->session->userdata('telephone'))."</td></tr>";
     echo "<tr><td>"."TIN :".($this->session->userdata('tin'))."</td></tr>";
     echo "<tr><td>"."VRN :".($this->session->userdata('vrn'))."</td></tr>";
     echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
    <br><br>
    <table>
      <?php
    echo "<tr><td  style=text-align:left>"."LPO NO: ".($this->session->userdata('lpo'))."</td></tr>"; 
     echo "<tr><td  style=text-align:left>"."ORDER/RECEIPT NO: ".($this->session->userdata('sale_id'))."</td></tr>";
     echo "<tr><td style=text-align:left>"."PAYMENT TYPE: ".($this->session->userdata('paytype'))."</td></tr>";  
     echo "<tr><td style=text-align:left>"."DATE :".($this->session->userdata('sale_date'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
     ?>
    </table>

    <br><br>
    <table class="customer_header">
      <?php 
     echo "<tr><td style=text-align:left>".heading('Bill To  :   ',4)."</td></tr>";
     echo "<tr><td style=text-align:left>"."Name : ".($this->session->userdata('c_name')).""."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."Address : ".($this->session->userdata('c_address'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."TIN : ".($this->session->userdata('c_tin'))."</td></tr>"; 
     echo "<tr><td style=text-align:left>"."VRN : ".($this->session->userdata('c_vrn'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
 <br><br>
 <div>
<table class="contents">
       <tr>
<td  style=text-align:left>No</td>
<td class='thead' style=text-align:left>Description</td>
<td class='thead' style=text-align:left>Batch</td>
<td class='thead' style=text-align:left>Expiration</td>
<td class='thead' style=text-align:left>Price</td>
<td class='thead' style=text-align:left>Qty</td>
<td class='thead' style=text-align:left>Amount</td>
    </tr>
    <hr></hr>
       <?php
      $sn=1;
     foreach($saleslist as $key =>$value){
       echo "<tr>
      <td  style=text-align:left>".$sn ."</td>
      <td  class='items' style=text-align:left>".$value['description']."</td>
      <td  class='items' style=text-align:left>".$value['batch']."</td>
      <td  class='items' style=text-align:left>".$value['expiry']."</td>
      <td  class='items' style=text-align:left>".$value['selling_price']."</td>
      <td  class='items' style=text-align:left >".$value['quantity']."</td>
      <td  class='items' style=text-align:left>".$value['amount']."</td>
      </tr>";
      $sn++;
     }
     ?>
     </table>
</div>

   </table>
     <?php
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "ORDER/RECEIPT TOTAL   ";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td  style=text-align:left>';
echo "Total (Vat Inclusive) : ". ($this->session->userdata('salestotalamount')) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left>';
echo "Tax Amount (18%)       : ". ($this->session->userdata('salesvatamount')) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left>';
echo "Items Sold          : ". ($this->session->userdata('totalitemssold')) ." Units";
echo '</td>'; echo '</tr>';

echo '<tr>';     echo '<td  style=text-align:left>';
echo "Delivered by : ". $this->session->userdata('collected_by');
echo '</td>'; echo '</tr>';
echo '</table>';
     ?>
<br>

<table>
     <?php
     echo '<tr>';     echo '<td  style=text-align:left>';
print_r("Prepared by : ".($this->session->userdata('cashier'))."<br>"); 
      echo '</td>'; echo '</tr>';
       echo '<tr>';     echo '<td  style=text-align:left>';
echo "Location : ".($this->session->userdata('receipt_location'))."<br>"; 
      echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td  style=text-align:left>';
echo ($this->session->userdata('stamp'));
echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td  style="text-align:center;font-size:10px;">';
echo '<div id="verification">';
echo ($this->session->userdata('response_verificationLink'));
echo '</td>';
echo '<td  style=text-align:center>';
echo "&nbsp &nbsp &nbsp".($this->session->userdata('response_rctvnum'))."&nbsp &nbsp &nbsp &nbsp &nbsp ".($this->session->userdata('response_http_code'));
echo '</div>';
echo '</td>';
 echo '</tr>';
?>
<tr><td>
<div id="qr-box" ><img src="<?= base_url('assets/qrcodes/qr_' . $this->session->userdata('sale_id') . '.png') ?>" alt="" width="70" height="70" style="border:none;" /></div>
</td></tr>
</table>
</div></div>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
