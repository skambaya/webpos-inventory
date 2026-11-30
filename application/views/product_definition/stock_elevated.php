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
  <title>Elevated Stock report filter</title>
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
  <label for="location">Choose location for the stock reports</label>
 <input type="text" class="location" id="location" name="location" placeholder="Stock location" autocomplete="off" required>
<div id="searchresult"></div>
  <label>Choose product</label>
        <input type="text" class="name" id="name" name="name" placeholder="Product name" autocomplete="off" required>
        <div id="searchresultname"></div>
<label>Product barcode</label>
        <input type="text" class="barcode" id="barcode" name="barcode" placeholder="Product barcode" autocomplete="off" >
    <hr>
<br>
  <form id="bybranch" name="bybranch" method="post" action="<?php echo base_url().'products/login/list_by_branch'; ?>">
    <label for="branch">Stock report: View by stock location</label>
    <input type="text" class="location" id="location" name="location" placeholder="Stock location" autocomplete="off" readonly required>
<div id="searchresult"></div>
     <input type="submit" value="Find By Branch" ><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="bystock" name="bystock" method="post" action="<?php echo base_url().'products/login/list_by_qty'; ?>">
    <label for="image">View by available quantity</label>
    <input type="text" name="stock" id="stock" placeholder="Stock less than.." autocomplete="off" required> 
    <label for="location">Stock location</label>
 <input type="text" class="location" id="location" name="location" placeholder="Choose location from the top" required readonly>
        <div id="searchresult"></div>
    <input type="submit" value="find By Qty" ><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="byexpiry" name="byexpiry" method="post" action="<?php echo base_url().'products/login/list_by_expiry'; ?>">
    <label for="image">Products expiring before :</label> <br>
    <input type="date" name="expiry" id="expiry" placeholder="Product expiry date" required><br><br> 
    <label for="location">Stock location</label>
 <input type="text" class="location" id="location" name="location" placeholder="Choose location from the top" autocomplete="off" required readonly>
        <div id="searchresult"></div>
    <input type="submit" value="find By Expiry">
    <?php echo br(2); ?>
  </form>
  <hr>
<br>
<form id="bybarcodeall" name="bybarcodeall" method="post" action="<?php echo base_url().'products/login/list_by_barcode_all'; ?>">
    <label for="image">Products by barcode all locations</label> <br><br>
    <label for="barcode">Barcode:</label>
 <input type="text" class="barcode" id="barcode" name="barcode" placeholder="barcode" autocomplete="off" required>
        <div id="searchresult"></div>
    <input type="submit" value="find By Barcode all locations">
    <?php echo br(2); ?>
  </form>
  <hr>
<br>
  <form id="bybarcodebylocation" name="bybarcodebylocation" method="post" action="<?php echo base_url().'products/login/list_by_barcode_by_location'; ?>">
    <label for="image">Product by barcode by location</label> <br>
    <label for="category">Product barcode</label>
        <input type="text" class="barcode" id="barcode" name="barcode" placeholder="Product barcode" autocomplete="off" required>
<label for="location">Stock location</label>
 <input type="text" class="location" id="location" name="location" placeholder="Choose location from the top" autocomplete="off" required readonly>
        <div id="searchresult"></div>
    <input type="submit" value="find By Bracode By Location"><?php echo br(2); ?>
  </form>
  <hr>
<br>
  <form id="bycategory" name="bycategory" method="post" action="<?php echo base_url().'products/login/list_by_category'; ?>">
    <label for="category">Product category:</label>
        <input type="text" class="category" id="category" name="category" placeholder="Product category" autocomplete="off" required>
        <div id="searchresultcategory"></div>
<label for="location">Stock location</label>
 <input type="text" class="location" id="location" name="location" placeholder="Choose location from the top" autocomplete="off" required readonly>
        <div id="searchresult"></div>
    <input type="submit" value="find By Category"><?php echo br(2); ?>
  </form>
    <hr>
<br>
  <form id="viewall" name="viewall" method="post" action="<?php echo base_url()."products/login/list_products/" ?>">
    <label for="image">View all</label>
    <input type="text" name="all" id="all" value="All"  placeholder="View all products" required> <input type="submit" value="View All">
    
  </form>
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
<script type="text/javascript">
    $(document).ready(function(){
        $("#barcode").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        var barcoValue = parseFloat(input);

            $("input[name='barcode']").val(barcoValue);
      }else{

        /*alert('nothing');*/
      }
         

        });
    });
  </script>


  <script type="text/javascript">
    $(document).ready(function(){
        $("#name").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchname_r",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresultname").html(data);
        $("#searchresultname").css("display","block");
        //$("#live_search_name").val('');
         
        }


        });
      }else{

        $("#searchresultname").css("display","none");
      }
         

        });
    });
  </script>
  <script>
function findProd(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;
            var inputBarco = row.querySelector('.thisbarco');
            var barcoValue = parseFloat(inputBarco.value);

            $("input[name='barcode']").val(barcoValue);
            $("#searchresultname").css("display","none");
            $("#name").val("");
        }
</script>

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
<script>
function findBranch(inputField) {
          // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var inputTin = row.querySelector('.thisbranch');
            // Get the price and quantity value and calculate the total


            var name = $("#inputField").value;
            alert(name);

            
          
            
        }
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
