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
  <title>Stock Transfer Definition</title>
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
        <h1>STOCK TRANSFER</h1>
      <h4>Transfer stock to:</h4>
      <div id="find_box">
     <form id="find" name="find" method="post" action='<?php echo base_url().'transfer_stock/transfer/find_store/'?>'>
               <input type="text" class="location" id="location" name="location" placeholder="Branch location" autocomplete="off" required>
        <div id="searchresultbranch"></div>
      <input type="submit" value="Find store">
      </form>
      <div style="height: 100px;"></div>
      <!--<form id="customerdefinition" action="<?php echo base_url().'pos/Cashsales/#/' ?>" method="post">
        <?php echo heading('Transfer stock to:','3','class="blue"'); ?>
        <label for="customername">Customer Name:</label>
        <input type="text" id="customername" name="customername" value="<?php echo $this->session->userdata('name');?>" placeholder="Customer name" required>
        <label for="tin">TIN number:</label>
        <input type="text" id="tin" name="tin" placeholder="Customer TIN" value="<?php echo $this->session->userdata('tin'); ?>" required>
        <label for="vrn">VRN number:</label>
        <input type="text" id="vrn" name="vrn" value="<?php echo $this->session->userdata('vrn');?>" placeholder="Customer VRN">
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo $this->session->userdata('address'). ", Tel: ". $this->session->userdata('telephone');?>" placeholder="Customer address" required>
        <input type="submit" value="Use Customer"><input type="submit" value="Clear" onclick="clearForm()">
      </form>-->
    </div>
  </div>
  </div>
    <div class="cart">
      <div class="customer">
      <h5>Recipient Branch Information</h5>
      Branch Name &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('branch_name');?></b> <br/>
      Branch Location &nbsp:&nbsp<b><?php echo $this->session->userdata('branch_location'). ", Tel: ". $this->session->userdata('branch_telephone');?> </b><br/>
      Branch ID &nbsp &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('branch_id'); ?></b><br/>
  </b><br/>
      <br/>
      <hr>
    </div>
      <h3>Transfer list</h3>
      <p style="font-family:monospace;"><?php print_r($this->session->userdata('success')); ?></p>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script type="text/javascript">
    $(document).ready(function(){
        $("#location").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchlocationbranch",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresultbranch").html(data);
        $("#searchresultbranch").css("display","block");
        }

        });
      }else{

        $("#searchresultbranch").css("display","none");
      }


        });
    });
  </script>
  <script> 
    function getValue() { 
      // Get the textarea element by its ID 
      let inputFields = document.getElementById("thisbranch"); 
     
      let value = inputFields.value; 
    

      //$('#location').val(value);
      

      $("input[name='location']").val(value);
      $("#searchresult").css("display","none");
      
    } 
  </script> 
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
