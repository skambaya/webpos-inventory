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
  <title>Billing Definition</title>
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
<div class="container-cashsales">
       <h7 style="font-family:monospace;"><?php print_r($this->session->userdata('notfound')); ?></h7><br/>
       <h1>CASH SALE</h1>
      <h4>Bill to:</h4>
      <div id="find_box">
      <div class="find_customers_tin">
<form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer/'; ?>">
      <input type="text" id="tin" class="find_cus_tin" name="tin" placeholder="Enter customer TIN" required><input type="submit" class="btn-find" value="Find"> 
      </form>
       <div id="searchresultcustomer" name="searchresultcustomer"></div>
    </div>
      <div class="find_customers_name" style="visibility:hidden;">
      <form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer_name/'; ?>">
      <input type="text" id="cus_name" class="find_cus_name" name="cus_name" placeholder="Enter customer NAME" required><input type="submit" class="btn-find" value="Find"> 
      </form>
    </div>
  </div>
      <!--<form id="customerdefinition" action="<?php echo base_url().'pos/Cashsales/#/' ?>" method="post">
        <?php echo heading('Bill to:','3','class="blue"'); ?>
        <label for="customername">Customer Name:</label>
        <input type="text" id="customername" name="customername" value="<?php echo $this->session->userdata('name');?>" placeholder="Customer name" required>
        <label for="tin" size="100">TIN number:</label>
        <input type="text" id="tin" name="tin" placeholder="Customer TIN" value="<?php echo $this->session->userdata('tin'); ?>" required>
        <label for="vrn">VRN number:</label>
        <input type="text" id="vrn" name="vrn" value="<?php echo $this->session->userdata('vrn');?>" placeholder="Customer VRN">
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo $this->session->userdata('address'). ", Tel: ". $this->session->userdata('telephone');?>" placeholder="Customer address" required>
        <input type="submit" value="Use Customer"><input type="submit" value="Clear" onclick="clearForm()">
      </form>-->
    </div>
    <div class="cart">
      <div class="customer">
      <h5>Customer Information</h5>
      Customer Name &nbsp &nbsp:&nbsp<b><?php echo "";?></b> <br/>
      Customer Address &nbsp:&nbsp<b><?php echo "";?> </b><br/>
      Customer TIN &nbsp &nbsp &nbsp:&nbsp<b><?php echo  ""; ?></b><br/>
      Customer VRN &nbsp &nbsp:&nbsp<b><?php echo "";?></b><br/>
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

        url:"<?php echo base_url(); ?>pos/Livesearchcustomer",
        method:"POST",
        data:{t_input:t_input},

        success:function(data){
        $("#searchresultcustomer").html(data);
        $("#searchresultcustomer").css("display","block");
        }

        });
      }else{

        $("#searchresultcustomer").css("display","none");
      }


        });
    });
  </script>

  <script>
function findCust(inputField) {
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
