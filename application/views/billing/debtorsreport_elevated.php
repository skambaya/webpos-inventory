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
   <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
     <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  <title>Debtors reports</title>
  
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar">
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
  <a href="#">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>

</div>

<!-- Content Section -->
<div class="container">
  Debtor reports
  <form id="bydate" name="bydate" method="post" action="<?php echo base_url().'pos/invoicing/list_debtors_by_date/'; ?>">
   <label for="image"><b>View By Date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
<input type="text" class="location" id="location" name="location"  autocomplete="off" placeholder="Invoice location" required>
<div id="searchresult"></div>
     <input type="submit" value="View By Range"><?php echo br(2); ?>

  </form>
    <hr>
<br>
  <form id="bytin" name="bytin" method="post" action="<?php echo base_url().'pos/invoicing/list_debtors_by_date_by_customer/'; ?>">
    <label for="image"><b>View by Customer by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="cus_tin" id="cus_tin" autocomplete="off" placeholder="Customer TIN" required> 
<input type="text" class="location" id="location" name="location"  autocomplete="off" placeholder="Invoice location" required>
<div id="searchresult"></div>
    <input type="submit" value="View By Tin By Date" ><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="bystatus" name="bystatus" method="post" action="<?php echo base_url().'pos/invoicing/list_debtors_by_date_by_status/'; ?>">
    <label for="image"><b>View by status by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <select required id="status" name="status">
  <option value="">-- Select status --</option>
  <option value="due =">PAID</option>
    <option value="due >">UNPAID</option>
</select>
<input type="text" class="location" id="location" name="location"  autocomplete="off" placeholder="Invoice location" required>
<div id="searchresult"></div>
    <input type="submit" value="View By status By Date"><?php echo br(2); ?>
  </form>
  <form id="viewall" name="viewall" method="post" action="<?php echo base_url()."pos/invoicing/list_all_debtors/" ?>">
    <label for="image"><b>View all</b></label>
    <input type="text" name="all" id="all" value="All"  placeholder="View all products" required> <input type="submit" value="View All">
    
  </form>
    <hr>
<br>
     </table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script type="text/javascript">
    $(document).ready(function(){
        $("#location").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchlocation",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        $("#searchresult").css("display","block");
        }

        });
      }else{

        $("#searchresult").css("display","none");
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