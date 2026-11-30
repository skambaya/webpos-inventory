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
  <title>Product Definition</title>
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
      <h1>Stock Definition</h1>
      <form id="find" name="find" method="post" action="<?php echo base_url().'products/login/find_product/' ?>">
      <label for="barcode">Search Product</label>
      <input type="text" id="barcode" name="barcode" placeholder="Enter product barcode" autocomplete="off" required>
      <?php print_r($this->session->userdata('success')); ?> <br>
      <input type="submit" value="Find by barcode" name="findBycode">
      <?php echo br(2); ?>
      <?php echo '<hr>'; ?>
      <?php echo br(3); ?>
    </form>

      <form id="find" name="find" method="post" action="<?php echo base_url().'products/login/find_product_name/' ?>">
      <label for="barcode">Search Product</label>
      <input type="text" id="name" name="name" placeholder="Enter product name" autocomplete="off" required>
      <div id="searchresultname"></div>
      <?php print_r($this->session->userdata('success')); ?> <br>
      <input type="submit" value="Find by name">
      <?php echo br(2); ?>
      <?php echo '<hr>'; ?>
      <?php echo br(3); ?>
    </form>

      <form id="productdefinition" action="<?php echo base_url().'products/login/save_product/' ?>" method="post">
        <?php echo heading('Create a new product','3','class="blue"'); ?>
        <label for="itemname">Product Name:</label>
        <input type="text" id="description" name="description" placeholder="Product description" autocomplete="off" required>
        <label for="barcode">Product Barcode:</label><br/>
        <input type="number" id="barcode" name="barcode" placeholder="Product barcode" autocomplete="off" required><br/>
        <label for="details">Product Details:</label>
        <input type="text" id="details" name="details" placeholder="Product details" autocomplete="off" required>
        <label for="details">Batch:</label>
        <input type="text" id="batch" name="batch" placeholder="Ba0001" autocomplete="off" value="Ba0001">
        <label for="taxgroup">Tax Group (1=18% ,3=0% ,4=0% ,5=Exempt):</label>
        <select required id="taxgroup" name="taxgroup">
  <option value="">-- Select tax group --</option>
  <option value="1">1</option>
    <option value="3">3</option>
  <option value="4">4</option>
  <option value="5">5</option>
</select>
<label for="sellingprice">Unit selling price:</label>
        <input type="text" id="sellingprice" name="sellingprice" placeholder="Product selling price" autocomplete="off" required>
        <label for="buyingprice">Unit Buying price:</label>
        <input type="text" id="buyingprice" name="buyingprice" placeholder="Product buying price" autocomplete="off" required>
        <label for="uom">Product UOM (Pcs or Carton):</label>
        <select required id="uom" name="uom">
  <option value="pcs">pcs</option>
  <option value="carton">carton</option>
</select>
        <label for="pcs">Pieces per unit:</label>
        <input type="number" id="pcs" name="pcs" placeholder="1" autocomplete="off" value="0" required>
        <label for="qty">Units Quantity:</label>
        <input type="text" id="qty" name="qty" placeholder="Product Quantity" autocomplete="off" value="0" required>
        <label for="expiry">Product Expiry:</label><br>
        <input type="date" id="expiry" name="expiry" autocomplete="off" value="" ><br><br>
        <label for="location">Product location</label>
        <input type="text" class="location" id="location" name="location" placeholder="Product location" autocomplete="off" required>
        <div id="searchresult"></div>
<label for="category">Product category:</label>
        <input type="text" class="category" id="category" name="category" placeholder="Product category" autocomplete="off" required>
        <div id="searchresultcategory"></div>
<label for="image">image:</label>
        <input type="text" id="image" name="image" placeholder="Image id" value="nil" autocomplete="off" required>
<label for="status">Product status (1= Active ,0=Inactive):</label>
        <select required id="status" name="status" value="1">
  <option value="1">1</option>
  <option value="0">0</option>
</select>

        <input type="submit" value="Register/Save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'"><input type="submit" value="Delete"  onclick="<?php echo base_url().'products/login/delete_product/' ?>">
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
