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
  <title>Elevated Receivable reports</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/definitions.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  
  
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
  <a href="#">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>

</div>

<!-- Content Section -->
<div class="container">
  <form id="bydate" name="bylocationbydate" method="post" action="<?php echo base_url()."pos/cashsales/receivable_by_date/"; ?>">Receivables report: 
    <label for="image"><b>View by location date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
<input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
<input type="text" class="location" id="location" name="location"  autocomplete="off" placeholder="Location" required>
<div id="searchresult"></div>
     <input type="submit" value="View location By Date"><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="bybarcode" name="byemployeebydate" method="post" action="<?php echo base_url()."pos/cashsales/receivable_by_employee_date/"; ?>">
    <label for="image"><b>View by employee by date</b></label><?php echo br(2); ?>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
    <input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="employee" id="employee" autocomplete="off" placeholder="employee name" required>
     <input type="submit" value="View By employee By Date" ><?php echo br(2); ?>
  </form> 
    <hr>
<br>
  <form id="viewall" name="alllocation" method="post" action="<?php echo base_url()."pos/cashsales/receivable_all/"; ?>">
    <label for="image"><b>View all locations by date</b></label><br/>
    <label for="image">From date</label>
    <input type="date" name="fromdate" id="fromdate" placeholder="From date" required>
    <label for="image">End date</label>
<input type="date" name="enddate" id="enddate" placeholder="End date" required><br><br>
    <input type="text" name="all" id="all" value="All LOCATIONS"  placeholder="View all products" required>
     <input type="submit" value="View All">
    
  </form>
    <hr>
<br>
     </table>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script type="text/javascript">
    $(document).ready(function(){
        $("#category").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchcategory",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresultcategory").html(data);
        $("#searchresultcategory").css("display","block");
        }

        });
      }else{

        $("#searchresultcategory").css("display","none");
      }


        });
    });
  </script>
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
    function getCategory() { 
      // Get the textarea element by its ID 
      let inputCategory = document.getElementById("thiscategory"); 
    
      // Get the value of the textarea 
      let categoryvalue = inputCategory.value; 
    
      // Display the value in an alert 
      //alert(value); 
      $('#category').val(categoryvalue);
      $("#searchresultcategory").css("display","none");
    } 
  </script> 
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
