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
  <title>Elevated Expenses report</title>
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
  <form id="bydate" name="bydate" method="post" action="<?php echo base_url().'expenses/expenses/expense_report_by_date'; ?>">
    <label for="image">Expenses report:</label><br><br><label>From date </label> 
    <input type="date" name="fromdate" id="fromdate" placeholder="Expenses from date" required> 
    <label for="image">To date </label>
    <input type="date" name="todate" id="todate" placeholder="Expenses to date" required> 
     <input type="text" name="location" id="location" placeholder="Location / Branch" required>
     <div id="searchresult"></div>
    <br><br>
    <input type="submit" value="Find By Date By Location"><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="viewallbydate" name="viewallbydate" method="post" action="<?php echo base_url()."expenses/expenses/expenses_all" ?>">
    <label for="image">View all locations by date</label> <br/>
    <label>From date </label> 
    <input type="date" name="fromdate" id="fromdate" placeholder="Expenses from date" required> 
    <label for="image">To date </label>
    <input type="date" name="todate" id="todate" placeholder="Expenses to date" required> 
    <input type="text" name="all" id="all" value="View All Locations By Date"  placeholder="View all locations by date" required> <input type="submit" value="View All Locations By Date">
    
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
