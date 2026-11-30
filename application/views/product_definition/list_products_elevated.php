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
  <title>Stock report display Elevated</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <style>
  	
  </style>
</head>
<body onload="calculateTotal()">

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
	<?php echo heading('Stock',3) ?>
<div style="overflow-x:auto;">
  
  <form action="/webpos/products/login/filter_like_product/" method="POST">
    <label>Filter by product name containing...</label><input type="text" name="txtfilter" class="txtfilter" autocomplete="off">
  </br>
  </br>
    <input type="submit" class="btn-filter" name="filternow" id="filternow" value="Filter/reload">
  </form>
<p><br/>
	<table>
		<tr>
<th>barcode</th>
<th>product name</th>
<th>description</th>
<th>category</th>
<th>vat group</th>
<th>stock</th>
<th>selling price</th>
<th>buying price</th>
<th>total price</th>
<th>total cost</th>
<th>expiry date</th>
<th>batch no.</th>
<th>status</th>
<th>location</th>
<th>view</th>
<th>delete</th>

		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
      
     foreach($productlist as $key =>$value){
     $sum=0;
     $sum += $value['buying_price'];
    //echo $sum;

     	if($value['status']==1){
     		$activity="Active";
     	}
     	else{
     		$activity="Inactive";
     	}
     	if($value['tax']==1){
     		$vat="18%";
     	}
     	elseif($value['tax']==3){
     		$vat="0%";
     	}
     	else{
     		$vat="EXEMPT";
     	}
     	echo "<tr>
      <td style=text-align:left>".$value['barcode']."</td> 
     	<td>".$value['productname']."</td>
     	<td>".$value['description']."</td>
     	<td>".$value['category']."</td>
     	<td>".$vat."</td>
     	<td>".number_format($value['stock'],2)."</td>
     	<td>".number_format($value['selling_price'],2)."</td>
     	<td>".number_format($value['buying_price'],2)."</td>
      <td>".number_format($value['selling_price']*$value['stock'],2)."<input type='number' class='txtSelling' readonly value=".$value['selling_price']*$value['stock'].">" ."</td>
      <td>".number_format($value['buying_price']*$value['stock'],2)."<input type='number' class='txtBuying' readonly value=".$value['buying_price']*$value['stock'].">" ."</td>
     	<td>".$value['expiry']."</td>
      <td>".$value['batch']."</td>
     	<td>".$activity."</td>
      <td>".$value['location']."</td>
      <td style=text-align:left>" .'<a href="/webpos/products/login/view_product/'.$value['barcode'].'">'.'View'. '</a>'. "</td> 
      <td style=text-align:left>"."  ".'<a href="/webpos/products/login/delete_product/'.$value['barcode'].'">'.'Delete'.'</a>'. "</td> 

     	</tr>";
     }

    
     ?>
     </table>
</div>

 <?php
     echo '<br/>';
     echo '<table>';
 echo '<tr>';     echo '<td>';
echo "*******STOCK SUMMARY*****";
echo '<br/>';
echo '<tr>'; echo '<td>';
echo "Total Items          : ".($this->session->userdata('totalitems')) ." Units";
echo '</td>'; echo '</tr>';
 
echo '</table>';
     ?>
    </div>
<table>
  <tr><td><div id="totalBuying"></div></td></tr>
<tr><td><div id="totalResult"></div></td></tr>
</table>
<script type="text/javascript">
  document.write(sub);
</script>

<script>
    function calculateTotal() {
      // Get all input fields with the class 'txtPrice' and txtQty
      var priceFields = document.getElementsByClassName('txtSelling');
      var total = 0;
      var costFields = document.getElementsByClassName('txtBuying');
      var cost=0;

      // Loop through each input field and add its value to the total
      for (var i = 0; i < priceFields.length; i++) {
        var fieldValue = (parseFloat(priceFields[i].value))*(1);
        var buyingValue = (parseFloat(costFields[i].value))*(1);
        if (!isNaN(fieldValue)) {
          total += fieldValue;
          cost +=buyingValue;
          
        }
      }

      // Display the total result
      const formatter=new Intl.NumberFormat('en-US',{style:'currency', currency:'USD'});
      
      document.getElementById('totalResult').innerHTML ="Total Selling Amount Tshs:" + total;
      document.getElementById('totalBuying').innerHTML ="Total Buying Amount Tshs: " + cost;
      //document.getElementById('totalTax').innerHTML = "Total Tax : " + vat;
      //totalNew=document.getElementById('totalResult').innerHTML;
      //alert(new Date());

    }
  </script>
  <script>
    $("#nextpage").on( "click", function(){
  //alert("The text has been changed.");
      var curoffset=$("#offset").val();
      var curlimit=$("#limit").val();
      var offset100=parseInt(curoffset)+100;
      $("#offset").val(offset100);
      $("#filternow").click();
});
  </script>
  <script>
    $("#prevpage").on( "click", function(){
  //alert("The text has been changed.");
      var curoffset=$("#offset").val();
      var curlimit=$("#limit").val();
      if(curoffset>=100){
        var offset100=parseInt(curoffset)-100;
      $("#offset").val(offset100);
      $("#filternow").click();
      }
      
});
  </script>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
