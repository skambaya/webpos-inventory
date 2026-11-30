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
  <title>Sales report | by date | by item  | by category | all</title>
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
  <?php echo heading('Sales report',3); print_r($this->session->userdata('dates'));  ?>
  <button onclick="toggleTable()">Show/Hide list</button>

<script>
function toggleTable() {
  const table = document.getElementById('list');
  table.style.display = (table.style.display === 'none') ? 'table' : 'none';
}
</script>

  <div style="overflow-x:auto;">
  <table id="list" style="display: none";>
    <tr>
<th>barcode</th>
<th>description</th>
<th style="text-align: center;">selling price</th>
<th>qty</th>
<th style="text-align: center;">buying price</th>
<th style="text-align: center;">buying amount</th>
<th>tax</th>
<th style="text-align: center;">vat amount</th>
<th style="text-align: center;">amount</th>
<th>sale id</th>
<th>sale date</th>
<th>cashier</th>
<th>customer name</th>
<th>customer tin</th>
<th>location</th>
<th>action</th>
    </tr>
     <?php
     if ($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager") {
     foreach($saleslist as $key =>$value){

       if($value['invoice']==""){
        echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td style='text-align: right;'>".number_format($value['selling_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['quantity'],2)."</td>
      <td style='text-align: right;'>".number_format($value['buying_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['buying_amount'],2)."</td>
      <td>".$value['tax']."</td>
      <td style='text-align: right;'>".number_format($value['vat_amount'],2)."</td>
      <td style='text-align: right;'>".number_format($value['amount'],2)."</td>
      <td>".$value['sale_id']."</td>
      <td>".$value['sale_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['c_name']."</td>
      <td>".$value['c_tin']."</td>
      <td>".$value['location']."</td>
      <td style=text-align:left>"."  ".'<a href="/webpos/pos/Cashsales/find_receipt_for_reprint/'.$value['sale_id'].'">'.'View'.'</a>'. "</td> 
      </tr>";      
       }else{
        echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td style='text-align: right;'>".number_format($value['selling_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['quantity'],2)."</td>
      <td style='text-align: right;'>".number_format($value['buying_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['buying_amount'],2)."</td>
      <td>".$value['tax']."</td>
      <td style='text-align: right;'>".number_format($value['vat_amount'],2)."</td>
      <td style='text-align: right;'>".number_format($value['amount'],2)."</td>
      <td>".$value['sale_id']."</td>
      <td>".$value['sale_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['c_name']."</td>
      <td>".$value['c_tin']."</td>
      <td>".$value['location']."</td>
      <td>".$value['invoice']."</td> 
      </tr>";
       }
     }
   }
     else{
         foreach($saleslist as $key =>$value){
       if($value['invoice']==""){
       echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td style='text-align: right;'>".number_format($value['selling_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['quantity'],2)."</td>
      <td style='text-align: right;'>"."_"."</td>
      <td style='text-align: right;'>"."_"."</td>
      <td>".$value['tax']."</td>
      <td style='text-align: right;'>".number_format($value['vat_amount'],2)."</td>
      <td style='text-align: right;'>".number_format($value['amount'],2)."</td>
      <td>".$value['sale_id']."</td>
      <td>".$value['sale_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['c_name']."</td>
      <td>".$value['c_tin']."</td>
      <td>".$value['location']."</td>
      <td style=text-align:left>"."  ".'<a href="/webpos/pos/Cashsales/find_receipt_for_reprint/'.$value['sale_id'].'">'.'View'.'</a>'. "</td> 
      </tr>";
      }else{
        echo "<tr>
      <td>".$value['barcode']."</td>
      <td>".$value['description']."</td>
      <td style='text-align: right;'>".number_format($value['selling_price'],2)."</td>
      <td style='text-align: right;'>".number_format($value['quantity'],2)."</td>
      <td style='text-align: right;'>"."_"."</td>
      <td style='text-align: right;'>"."_"."</td>
      <td>".$value['tax']."</td>
      <td style='text-align: right;'>".number_format($value['vat_amount'],2)."</td>
      <td style='text-align: right;'>".number_format($value['amount'],2)."</td>
      <td>".$value['sale_id']."</td>
      <td>".$value['sale_date']."</td>
      <td>".$value['cashier']."</td>
      <td>".$value['c_name']."</td>
      <td>".$value['c_tin']."</td>
      <td>".$value['location']."</td>
      <td>".$value['invoice']."</td>
      </tr>";

      }


     }
     }
     ?>
     </table>
   </div>

     <?php
     echo '<br/>';
     echo '<table >';
 echo '<tr>';     echo '<td class="summary">';
echo " SUMMARY FOR THE PERIOD";
echo '</td>'; echo '</tr>';

     echo '<tr>';     echo '<td class="summary">';
echo "Total Amount Sales : ". number_format(($this->session->userdata('salestotalamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>'; echo '<td class="summary">';
echo "Total Tax       : ". number_format(($this->session->userdata('salesvatamount')),2) ."Tshs";
echo '</td>'; echo '</tr>';
if ($this->session->userdata('role')=='admin' Or $this->session->userdata('role')=='manager' Or $this->session->userdata('role')=='owner') {
  // code...

echo '<tr>';     echo '<td class="summary">';
echo "Total Buying Amount : ". number_format(($this->session->userdata('buyingtotal')),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>';     echo '<td class="summary">';
echo "Profit / Loss  : ".number_format((($this->session->userdata('salestotalamount'))- ($this->session->userdata('buyingtotal'))),2) ."Tshs";
echo '</td>'; echo '</tr>';
echo '<br/>';

}else{

  echo '<tr>';     echo '<td class="summary">';

echo '</td>'; echo '</tr>';
echo '<br/>';

echo '<tr>';     echo '<td class="summary">';

echo '</td>'; echo '</tr>';
echo '<br/>';

}


echo '<br/>';
echo '<tr>'; echo '<td class="summary">';
echo "Total Items Sold          : ". number_format(($this->session->userdata('totalitemssold')),0) ." Units";
echo '</td>'; echo '</tr>';
 echo '<tr>';    
echo '</table>';
     ?>
    </div>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
