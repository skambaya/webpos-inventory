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
  <title>Product Split Definition</title>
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
      <h1>Stock Splitting</h1>
            <form id="find" name="find" method="post" action="<?php echo base_url().'products/login/find_split_product/'?>">
      <label for="barcode">Search Product</label>
      <input type="text" id="barcode" name="barcode" placeholder="Enter product barcode or name" autocomplete="off" required>
      <?php print_r($this->session->userdata('success')); ?> <br>
      <input type="submit" value="Find by barcode or name">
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
    
        <form id="productdefinition"  method="post" action="<?php echo base_url().'products/login/save_product_split/'?>">
        <?php echo heading('Create a new product','3','class="blue"'); ?>
        <label for="itemname">Product Name:</label>
        <input type="text" id="description" name="description" value="<?php echo $this->session->userdata('productname'); ?>" placeholder="Product description" autocomplete="off" required readonly>
        <label for="barcode">Barcode to split from (Carton):</label><br/>
        <input type="number" id="cartonbarcode" name="cartonbarcode" value="<?php echo $this->session->userdata('barcode'); ?>" placeholder="Product carton barcode" autocomplete="off" required readonly ><br/>
        <label for="barcode">Product Barcode to split into (Pcs): (Search name above)</label><br/>
        <input type="number" id="barcode" name="barcode" value="" placeholder="Product barcode" autocomplete="off" required readonly><br/>
        <label for="details">Product Details:</label>
        <input type="text" id="details" name="details" value="<?php echo $this->session->userdata('description'); ?>" placeholder="Product details" autocomplete="off" required readonly>
        <label for="details">Batch:</label>
        <input type="text" id="batch" name="batch" value="<?php echo $this->session->userdata('batch'); ?>" autocomplete="off" readonly>
        <label for="taxgroup">Tax Group :</label>
        <select required id="taxgroup"  value="<?php echo $this->session->userdata('tax'); ?>"  name="taxgroup" readonly>
  <option value="<?php echo $this->session->userdata('tax'); ?>" ><?php echo $this->session->userdata('tax'); ?></option>
</select>
<label for="sellingprice">Selling price (per piece):</label>
        <input type="text" id="sellingprice" name="sellingprice" value="<?php echo $this->session->userdata('selling_price'); ?>"  placeholder="Product selling price" autocomplete="off" required>
        <label for="buyingprice">Buying price (per piece):</label>
        <input type="text" id="buyingprice" name="buyingprice" value="<?php echo $this->session->userdata('buying_price'); ?>"  placeholder="Product buying price" autocomplete="off" required>
         <label for="uom">Product UOM (only Carton can be splitted):</label>
        <select required id="uom" name="uom" value="">
          
          <option value="<?php echo $this->session->userdata('uom'); ?>" readonly><?php echo $this->session->userdata('uom'); ?></option>

</select>
<label for="pcs">Pieces per unit:</label>
        <input type="number" id="pcs" name="pcs" autocomplete="off" value="<?php echo $this->session->userdata('pcs'); ?>" required readonly>
        <label for="qty">Units Quantity:</label>
        <input type="text" id="qty" name="qty" value="<?php echo $this->session->userdata('stock'); ?>"  placeholder="Product Quantity" autocomplete="off" required readonly>
        <label for="expiry">Product Expiry:</label><br>
        <input type="date" id="expiry" value="<?php echo $this->session->userdata('expiry'); ?>" name="expiry" placeholder="" autocomplete="off" required  readonly><br><br>
        <label for="location">Product location</label>
  <input type="text" class="location" id="location" name="location" value="<?php echo $this->session->userdata('location'); ?>" placeholder="Product location" autocomplete="off" required readonly>
        <div id="searchresult"></div>
        <label for="location">Product category:</label>
        <input type="text" class="category" id="category" name="category" value="<?php echo $this->session->userdata('category'); ?>" placeholder="Product category" required readonly>
        <div id="searchresultcategory"></div>
<label for="image">image:</label>
        <input type="text" id="image"value="<?php echo $this->session->userdata('image'); ?>"  name="image" placeholder="Image id" autocomplete="off" required readonly>
<label for="status">Product status (1= Active ,0=Inactive):</label>      
  <select required id="status" name="status" value="<?php echo $this->session->userdata('status'); ?>" readonly><?php echo $this->session->userdata('status'); ?></option>
<option value="1">1</option>
  <option value="0">0</option>
</select>
<br/>
        <input type="submit" value="Split and save"><input type="submit" value="Clear" onclick="clearForm()"><input type="submit" value="Quit/Home"  onclick="location.href='<?php echo base_url() ?>'">
      </form>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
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
            $("input[name='barcode']").val(barcoValue);
            $("#findBycode").click();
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
            tinValue =parseFloat(inputTin.value) || 0;

            
            alert(tinValue);
            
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
