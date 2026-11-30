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
  <title>Transfer Note</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/order.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  
</head>
<body>

<!-- Navigation Bar -->

<!-- Content Section -->
<div class="text-center">
<a href="/webpos/transfer_stock/transfer/"> &larr; &nbsp; &nbsp;&nbsp; &nbsp;</a>
<a href="/webpos/transfer_stock/transfer/find_transfer_note_for_print"><class="btn btn-primary" id="print-btn">Print/Save</a>
</div>
<div class="container">
  <?php echo heading('Stock Transfer Note ',3); print_r($this->session->userdata('dates'));  ?>
  <br>
  <table class="receipt_header">
   
     <?php 
     echo "<tr><td>".($this->session->userdata('company'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('address'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('city'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('box'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('telephone'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('tin'))."</td></tr>";
     echo "<tr><td>".($this->session->userdata('vrn'))."</td></tr>";
     echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
    <br><br>
    <table>
      <?php
     echo "<tr><td  style=text-align:left>"."TRANSFER NOTE NO: ".($this->session->userdata('transfer_id'))."</td></tr>";
     echo "<tr><td style=text-align:left>"."FROM LOCATION : ".($this->session->userdata('slocation'))."</td></tr>";  
     echo "<tr><td style=text-align:left>"."TRANSFER DATE :".($this->session->userdata('transfer_date'))."</td></tr>"; 
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";
     ?>
    </table>

    <br><br>
    <table class="customer_header">
      <?php 
     echo "<tr><td style=text-align:left>".heading('RECEIVED BY  :   ',4)."</td></tr>";
     echo "<tr><td style=text-align:left>"."To Location : ".($this->session->userdata('to_branch')).""."</td></tr>";  
      echo "<tr><td>"."<hr></hr>                          "."</td></tr>";

      ?>
    </table>
 <br><br>
    <table>
       <tr>
<td style=text-align:left>No</td>
<td style=text-align:left>Description</td>
<td style=text-align:left>Qty</td>
    </tr>
       <?php
      $sn=1;
     foreach($transferlist as $key =>$value){
       echo "<tr>
      <td> $sn.</td>
      <td style=text-align:left>".$value['description']."</td>
      <td style=text-align:left>".$value['quantity']."</td>
      </tr>";
      $sn++;
     }
     ?>
     </table>
     <?php
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "TRANSFER SUMMARY   ";
echo '</td>'; echo '</tr>';

echo '<br/>';
echo '<tr>'; echo '<td  style=text-align:left>';
echo "Items Transfered          : ". ($this->session->userdata('totalitemssold')) ." Units";
echo '</td>'; echo '</tr>';
echo '</table>';
     ?>
<br>

<table>
     <?PHP
     echo '<tr>';     echo '<td  style=text-align:left>';
print_r("Served by : ".($this->session->userdata('sname'))."<br>"); 
      echo '</td>'; echo '</tr>';
       echo '<tr>';     echo '<td  style=text-align:left>';
echo "Current Location : ".($this->session->userdata('slocation'))."<br>"; 
      echo '</td>'; echo '</tr>';
echo '<tr>';     echo '<td  style=text-align:left>';
echo ($this->session->userdata('stamp'));
echo '</td>'; echo '</tr>';
     ?>
</table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
