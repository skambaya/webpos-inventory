<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html>
<head>
  <style>
* {
  box-sizing: border-box;
}



/* Add responsive styling */
    @media only screen and (max-width: 768px) {




    }
</style>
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
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/billing.css'?>">
     <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <title>Webpos Inventory System</title>
  
</head>
<body>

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
  <a href="admin/userdefinition/">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>
  <?php //include(base_url().'admin_menu.php');  ?>
  


</div>

<!-- Content Section -->
<div class="container">
Hi.. <div   class="hi" ><?php echo $this->session->userdata('sname');?></div><br/>
<div   class="hi" ><?php echo "Company            : ". $this->session->userdata('company');?></div>
<div   class="hi" ><?php echo "TIN                : ". $this->session->userdata('tin');?></div>
<div   class="hi" ><?php echo "Session ID         : ". $this->session->userdata('sid');?></div>
<div   class="hi" ><?php echo "Inventory location : ". $this->session->userdata('slocation');?></div>
<div  class="hi" ><?php echo "Region /city        : ".$this->session->userdata('user_city');?></div>
<div   class="hi" ><?php echo "Privilege          : ".$this->session->userdata('role');?></div>
<div  class="hi" ><?php echo " Date               : ". date("D,d/M/Y" ." "); ?></div>

</div>
  <?php
 
   if(null==!$this->session->userdata('totalsalesstats')){
   $totalsalesstats=$this->session->userdata('totalsalesstats');
   $ttlsales=number_format($totalsalesstats);
 }else{$ttlsales=0;}


if(null==!$this->session->userdata('qtysalesstats')){
   $qtysalesstats=$this->session->userdata('qtysalesstats');
   $ttlqty=number_format($qtysalesstats);
 }else{$ttlqty=0;}


 if(null==!$this->session->userdata('totalpurchasesstats')){
   $totalpurchasesstats=$this->session->userdata('totalpurchasesstats');
   $ttlpurchases=number_format($totalpurchasesstats);
 }else{$ttlpurchases=0;}


if(null==!$this->session->userdata('totalreceivablesstats')){
   $totalreceivablesstats=$this->session->userdata('totalreceivablesstats');
   $ttlreceivable=number_format($totalreceivablesstats);
 }else{$ttlreceivable=0;}

if(null==!$this->session->userdata('totalpaiddebtsstats')){
   $totalpaiddebtsstats=$this->session->userdata('totalpaiddebtsstats');
   $ttlpaid=number_format($totalpaiddebtsstats);
 }else{$ttlpaid=0;}

if(null==!$this->session->userdata('totalpaidpurchasesstats')){
   $totalpaidpurchasesstats=$this->session->userdata('totalpaidpurchasesstats');
   $ttlpaidpurchases=number_format($totalpaidpurchasesstats);
 }else{$ttlpaidpurchases=0;}

 if(null==!$this->session->userdata('totalduepurchasesstats')){
   $totalduepurchasesstats=$this->session->userdata('totalduepurchasesstats');
   $ttlduepurchases=number_format($totalduepurchasesstats);
 }else{$ttlduepurchases=0;}

  if(null==!$this->session->userdata('totalpurchasesqtystats')){
   $totalpurchasesquantity=$this->session->userdata('totalpurchasesqtystats');
   $totalpurchasedquantity=number_format($totalpurchasesquantity);
 }else{$totalpurchasedquantity=0;}

 if(null==!$this->session->userdata('totalduestats')){
   $totalduestats=$this->session->userdata('totalduestats');
   $ttldue=number_format($totalduestats);
 }else{$ttldue=0;}

  ?>
<h4>Today in summary</h4>

<div class="clearfix">
  <div class="box" align="center">
  <p><b>Total Cash Sales</b></p>
   <p><?php echo $ttlsales; ?>
 </p></div>

  <div class="box" align="center">
  <p><b>Items Sold /Invoiced</b></p>
   <p><?php echo  $ttlqty; ?></p>
  </div>

  <div class="box" align="center">
   <p><b>Total Items Purchased</b></p>
   <p><?php echo $totalpurchasedquantity;?></p>
  </div></div>


<div class="clearfix">
  <div class="box" align="center">
  <p><b>Total Invoices</b></p>
   <p><?php echo $ttlreceivable;?></p>
  </div>

  <div class="box" align="center">
  <p><b>Total Paid Invoices</b></p>
   <p><?php echo $ttlpaid;?></p>
  </div>

  <div class="box" align="center">
 <p><b>Total Due Invoices</b></p>
<p><?php if($ttldue>0){ echo $ttldue ." ".'<a href="/webpos/pos/invoicing/list_debtors_my_location">&#128269;</a>';}else{echo "No dues"." "."&#128077;";}?></p>
  </div></div>

<div class="clearfix">
  <div class="box" align="center">
  <p><b>Total Purchases</b></p>
   <p><?php echo $ttlpurchases;?></p>
  </div>

  <div class="box" align="center">
  <p><b>Total Paid Purchases</b></p>
   <p><?php echo $ttlpaidpurchases;?></p>
  </div>

  <div class="box" align="center">
   <p><b>Total Due Purchases</b></p>
   <p><?php if($ttlduepurchases>0){ echo $ttlduepurchases ." ".'<a href="/webpos/purchasing/purchase_activity/creditors_my_location/">&#128269;</a>';}else{echo "No dues"." "."&#128077;";}?></p>
  </div>
</div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
