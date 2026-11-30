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
  <title>Local Purchase Order Definition</title>
  <style>
   
  </style>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/billing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
</head>
<body>
<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
  

  <?php print_r($this->session->userdata('smenu'));  ?>
</div>

<!-- Content Section -->
<div class="container">
       <h7 style="font-family:monospace;"><?php print_r($this->session->userdata('notfound')); ?></h7><br/>
       <div class="cashsale"><h1>PURCHASE ORDER</h1></div>
      <h4>Local purchase order to:</h4>
      <div id="find_box">
      <div class="find_customers_tin">
<form id="find" name="find" method="post" action="<?php echo base_url().'purchasing/purchase_activity/find_supplier_lpo/'; ?>">
      <input type="text" id="tin" size="10" name="tin" placeholder="Enter supplier TIN" required><input type="submit" value="Find supplier">
      </BR></BR></BR></BR></BR></BR>
      </form>
      <div id="searchresultsupplier" name="searchresultsupplier"></div>
    </div>
      <div class="find_customers_name"  style="visibility:hidden;">
      <form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer_proforma_name/'; ?>">
      <input type="text" id="cus_name" class="find_cus_name" name="cus_name" placeholder="Enter supplier NAME" required><input type="submit" class="btn-find" value="Find"> 
      </form>
    </div>
  </div>
    <div class="cart">
      <div class="customer">
      <h5>Supplier Information</h5>
      Supplier Name &nbsp &nbsp:&nbsp<b><?php echo "";?></b> <br/>
      Supplier Address &nbsp:&nbsp<b><?php echo "";?> </b><br/>
      Supplier TIN &nbsp &nbsp &nbsp:&nbsp<b><?php echo ""; ?></b><br/>
      Supplier VRN &nbsp &nbsp:&nbsp<b><?php echo "";?></b><br/>
      <br/>
      <hr>
    </div>
      <h3>Shopping Cart</h3>
      <p style="font-family:monospace;"><?php print_r($this->session->userdata('success')); ?></p>
    </div>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  

  <script src="jquery.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){
        $("#tin").keyup(function(){
      var t_input=$(this).val();
      //alert(t_input);
      if(t_input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>purchasing/Livesearchsupplier",
        method:"POST",
        data:{t_input:t_input},

        success:function(data){
        $("#searchresultsupplier").html(data);
        $("#searchresultsupplier").css("display","block");
        }

        });
      }else{

        $("#searchresultsupplier").css("display","none");
      }


        });
    });
  </script>
   <script>
function findSupplier(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var inputTin = row.querySelector('.thistin');
            // Get the price and quantity value and calculate the total
            var tinValue = parseFloat(inputTin.value);

            $("#tin").val(tinValue);
            
            
        }
</script>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
