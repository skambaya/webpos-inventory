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
  <title>Openning/closing Stock taking </title>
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
      <h1>Opening/closing Stock Taking</h1>
     

      <form id="productdefinition"  method="post">
     
        <label for="stockdate">Stock taking date:</label><br>
        <input type="date" id="stockdate" name="stockdate" autocomplete="off" value=""  required><br><br>
<label for="stockdate">Stock taking type:</label>
        <select required id="type" name="type" value="Closing">
  <option value="Opening">opening</option>
  <option value="Closing">closing</option>
</select>

        <input type="submit" value="Run stock taking" formaction='<?php echo base_url().'products/login/save_stock_taking/'?>'><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'"><input type="submit" value="Undo stock" formaction='<?php echo base_url().'products/login/undo_stock_taking/'?>'>
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script type="text/javascript">
    $(document).ready(function(){
        $("#name").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchname_p",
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

            $("#barcode").val(barcoValue);
            $("#findBycode").click();
            $("#searchresultname").css("display","none");
            $("#name").val("");
        }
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
    
      // Get the value of the textarea 
      let value = inputFields.value; 
    
      // Display the value in an alert 
      //alert(value); 
      $('#location').val(value);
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
