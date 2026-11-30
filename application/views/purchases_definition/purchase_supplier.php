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
  <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">-->
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/purchase_billing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Purchases Definition</title>
  <script type="text/javascript">
    $(document).ready(function(){
         var html= '<tr><td width="36"><input class="txtBarcode" type="text" id="txtBarcode" name="txtBarcode[]" required="" autocomplete="off" readonly></td><td><input class="txtProductname" type="text" id="txtProductname" name="txtProductname[]" required="" autocomplete="off" size="50" readonly></td><td><input class="txtPrice" type="number" id="txtPrice" name="txtPrice[]" required="" autocomplete="off" size="6" value="0" oninput="updateTotal(this)" onclick="calculateTotal()"></td><td><input class="txtQty" type="number" id="txtQty" name="txtQty[]" required="" value="1" autocomplete="off" size="3" oninput="updateTotal(this)" onclick="calculateTotal()"></td><td><input class="txtAmount" type="number" id="txtAmount" name="txtAmount[]" required="" autocomplete="off" size="6" readonly></td><!--<td><span class="itemTotal">0</span></td>--><td><input class="txtBuying" type="text" id="txtBuying" name="txtBuying[]" required="" autocomplete="off" size="6" oninput="updateTotal(this)" onclick="calculateTotal()"></td><td><input class="txtDiscount" type="number" id="txtDiscount" name="txtDiscount[]" required="" autocomplete="off" size="0"></td><td><input class="txtTax" type="text" id="txtTax" name="txtTax[]" required="" autocomplete="off" size="2" readonly></td><td><input class="txtExpiry" type="date" id="txtExpiry" name="txtExpiry[]" value="2000-01-01" autocomplete="off" size="10"></td><td><input class="txtBatch" type="text" id="txtBatch" name="txtBatch[]" required="" autocomplete="off" size="4" value="0000"></td><td><input class="txtCategory" type="text" id="txtCategory" name="txtCategory[]" required="" autocomplete="off" size="10" readonly></td><td><input class="btn-done" type="button" name="done" id="done" value="Update"  onclick="calculateTotal()"></td><td><input class="button btn-warning" type="button" name="remove" id="remove" value="X"  onclick="calculateTotal()"></td></tr>';
      
      var sub=0;
      var x = 1;
        $("#add").click(function(){

$("#table_field").append(html);
$("#add").css('visibility','hidden');
$('#setthevalues').click();
$('#refresh_total').click();
          //$("#txtBarcode").last().css('background-color','yellow');
$("#inputproductname").val('');
$("#inputbarcode").val('');
$("#inputdescription").val('');
$("#inputcategory").val('');
$("#inputtax").val('');
$("#inputselling_price").val('');
$("#inputbuying_price").val('');
$("#inputproductid").val('');
$("#live_search_name").val('');
$("#live_search").val('');
$("#searchresult").css("display","none");
$("#live_search").focus();
  });

        $("#table_field").on('click','#remove',function(){
          $(this).closest('tr').remove();
        });
      });
   </script>
<script>
  setInterval(function(){
        var inputName=$("#inputproductname").val();
        productNew=inputName;
        //alert(inputName);

        var inputBarcode=$("#inputbarcode").val();
        barcodeNew=inputBarcode;

        var inputDescription=$("#inputdescription").val();
        descriptionNew=inputDescription;

        var inputProductname=$("#inputproductname").val();
        productnameNew=inputProductname;

        var inputCategory=$("#inputcategory").val();
        categoryNew=inputCategory;

        var inputTax=$("#inputtax").val();
        taxNew=inputTax;

        var inputSelling_price=$("#inputselling_price").val();
        sellingNew=inputSelling_price;

        var inputBuying_price=$("#inputbuying_price").val();
        buyingNew=inputBuying_price;

        amountNew=buyingNew*1;

        calculateTotal();

   },1000);
   </script>
   
   <script>
      $(document).ready(function () {
         $('#setthevalues').click(function () {

    
            $(".txtBarcode:last").val(barcodeNew);
             $(".txtProductname:last").val(productnameNew);
             $(".txtCategory:last").val(categoryNew);
             $(".txtTax:last").val(taxNew);
             $(".txtPrice:last").val(sellingNew);
             $(".txtBuying:last").val(buyingNew);
             $(".txtAmount:last").val(amountNew);
             $(".txtDiscount:last").val(0);

  
            /* //Disabled for browser compatibility, used the above instead
            $('#table_field').find(txtBarcode).last().val(barcodeNew);
            ////$('#table_field').find(txtName).last().val(productNew);
            $("#table_field").find(txtProductname).last().val(productnameNew);
            $('#table_field').find(txtCategory).last().val(categoryNew);
            $('#table_field').find(txtTax).last().val(taxNew);
            $('#table_field').find(txtPrice).last().val(sellingNew);
            $('#table_field').find(txtBuying).last().val(buyingNew);
            $('#table_field').find(txtAmount).last().val(amountNew);
            $('#table_field').find(txtDiscount).last().val(0);
            */
          
         });
      });
   </script>
   
  <style>  

  
      /*Cart list styling ends*/
      
      /* Style the icon */
  


  </style>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>New transaction</title>
  <link rel="stylesheet" type="text/css" href="mycss.css">
  <script src="jquery-3.7.0.js" ></script>
    
</head>
<body>
<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>

  <?php print_r($this->session->userdata('smenu'));  ?>
</div>

<!-- Content Section -->
<div class="container">
      <h7 style="font-family:monospace;">Previous Purchase No: <?php print_r($this->session->userdata('prev_inv'));  ?></h7>
      <div class="cashsale"><h1>PURCHASES</h1></div>
      <h5>Supplied From:</h5>
      <form id="find" name="find" method="post" action='<?php echo base_url().'purchasing/purchase_activity/find_supplier/'?>'>
      <input type="text" id="tin" size="10" name="tin" placeholder="Enter supplier TIN" required><input type="submit" value="Find supplier" name="findsupplier" id="findsupplier">
      </form>
      <div id="searchresultsupplier" name="searchresultsupplier"></div>
    </div>

      <div class="find_customers_name"  style="visibility:hidden;">
      <form id="find" name="find" method="post" action="<?php echo base_url().'purchasing/purchase_activity/find_supplier_name/'; ?>">
      <input type="text" id="cus_name" class="find_cus_name" name="cus_name" placeholder="Enter customer NAME" required><input type="submit" class="btn-find" value="Find"> 
      </form>
      </div>
    <div class="cart">
      <div class="customer">
      <h5>Supplier Information</h5>
      Supplier Name &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('name');?></b> <br/>
      Supplier Address &nbsp:&nbsp<b><?php echo $this->session->userdata('address'). ", Tel: ". $this->session->userdata('telephone');?> </b><br/>
      Supplier TIN &nbsp &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('tin'); ?></b><br/>
      Supplier VRN &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('vrn');?></b><br/>
      
      <br/>
      <hr>
    </div>
    <!-- LiveSearch area starts here-->
    <table><tbody><td><div class="search">
<h4 class="headbarcode">Product Barcode</h4>
<input type="text" class="form-control" id="live_search" autocomplete="off" placeholder="Search....">

</div></td><td><div class="search">

<h4>Product Name</h4>
<input type="text" class="form-control" id="live_search_name" autocomplete="off" placeholder="Search...." align="right">
</div></td> </tbody></table>
<input class="btn-add" type="button" name="add" id="add" value="Add"><input class="btn-add" type="button" name="select" id="select" value="Select">

    
  <div id="searchresult"></div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
      $("#add").css('visibility','hidden');
        $("#live_search").keypress(function(event){
          var keycode=event.keyCode || event.which;
          if(keycode=='13'){
            //alert('enter key');
      var input=$(this).val();
      //alert(barcodeNew);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchpurchases",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        $("#searchresult").css("display","block");
        //$("#live_search").val('');
        $("#add").css('visibility','visible');
        
         }


        });
      }else{

        $("#searchresult").css("display","none");
      }

    }
        });
    });
  </script>

  <script type="text/javascript">
    $(document).ready(function(){
      $("#add").css('visibility','hidden');
        $("#live_search").click(function(){
      var input=$(this).val();
      //alert(barcodeNew);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchpurchases",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        $("#searchresult").css("display","block");
        //$("#live_search").val('');
        $("#add").css('visibility','visible');
        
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
        $("#txtInvoice").on("input",function(){
      var input=$(this).val();
      //alert(barcodeNew);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearch_inv",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult_inv").html(data);
        $("#searchresult_inv").css("display","block");
        //$("#live_search").val('');
        $("#add").css('visibility','visible');
        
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
      $("#add").css('visibility','hidden');
        $("#live_search_name").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>/pos/Livesearchnamepurchases",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        $("#searchresult").css("display","block");
        //$("#live_search_name").val('');
        $("#add").css('visibility','visible');
         
        }


        });
      }else{

        $("#searchresult").css("display","none");
      }


        });
    });
  </script>

<!-- LiveSearch area Ends here-->

<form class="insert-form" id="insert-form" method="post" action='<?php echo base_url().'purchasing/purchase_activity/save_purchases/'?>' autocomplete="off">  
<div class="input-field" style="overflow-x:auto;">
<table id="table_field" style="overflow-x:auto;">
<h3>Purchased items list</h3>
  <tr>
  <td><label for="LPO" id="LPO">PO No:</label><input class="form-control" type="text" id="txtLpo" name="txtLpo" required="" autocomplete="off" value="n/a" size="10"  onkeypress="return /[0-9a-zA-Z]/i.test(event.key)"></td>
  <td><label for="invoice" id="invoice">Invoice No:</label><input class="form-control" type="text" id="txtInvoice" name="txtInvoice" required autocomplete="off"  size="10"  onkeypress="return /[0-9a-zA-Z]/i.test(event.key)"><div style="height: 10px; width:auto; position: relative; float: left; top: -30px;" id="searchresult_inv"></div></td>
  <td><label for="paid" id="paid">Paid or Credit:</label><select required id="txtPaid" name="txtPaid">
  <option value="">Status -</option>
  <option value="paid">Fully paid</option>
  <option value="notpaid">Partially</option>
  <option value="notpaid">Not paid</option>
</select></td>
  <td><label for="comment" id="comment">Comments:</label><input class="form-control" type="text" id="txtComment" name="txtComment" required="" autocomplete="off"  size="5" value="Normal"></td>
  <td><label for="truck" id="truck">Truck Reg.:</label><input class="form-control" type="text" id="txtTruck" name="txtTruck" required="" autocomplete="off"  size="5" value="TxxxAAA" required onkeypress="return /[0-9a-zA-Z]/i.test(event.key)"></td>
</tr>

<th class="tdBarcode">Barcode</th>
<th >Product name</th>
<th >Selling price</th>
<th>Quantity</th>
<th>Buying Amount</th>
<th>Buying price</th>
<th>% -</th>
<th>Tax</th>
<th>Expiry</th>
<th>Batch</th>
<th>Category</th>
</tr>


 <!--First Data fields starts here
<tr>
  <td><input class="form-control" type="text" id="txtBarcode" name="txtBarcode[]" required="" autocomplete="off"></td>
  <td><input class="form-control" type="text" id="txtDescription" name="txtDescription[]" required="" autocomplete="off" size="50%"></td>
  <td><input class="form-control" type="number" id="txtPrice" name="txtPrice[]" required="" autocomplete="off" size="6%"></td>
  <td><input class="form-control" type="number" id="txtQty" name="txtQty[]" required="" autocomplete="off" size="0%"></td>
  <td><input class="form-control" type="text" id="txtAmount" name="txtAmount[]" required="" autocomplete="off" size="6%"></td>
  <td><input class="form-control" type="text" id="txtBuying" name="txtBuying[]" required="" autocomplete="off" size="6%"></td>
  <td><input class="form-control" type="number" id="txtDiscount" name="txtDiscount[]" required="" autocomplete="off" size="3%"></td>
  <td><input class="form-control" type="text" id="txtTax" name="txtTax[]" required="" autocomplete="off" size="2%"></td>
  <td><input class="form-control" type="text" id="txtCategory" name="txtCategory[]" required="" autocomplete="off" size="10%"></td> 
  <td><input class="btn-done" type="button" name="done" id="done" value="Update"></td>
  <td><input class="btn-warning" type="button" name="remove" id="remove" value="X"></td>
</tr>
-->
</table>
<center>
  <td><input type="button" class="btn-add" name="refresh_total" id="refresh_total" onclick="calculateTotal()" value="Refresh/SubTotal"></td>
  <td><input class="btn-save" type="submit" name="save" id="save" value="Save purchases"></td>
  <td><input type="button" class="btn-add" id="setthevalues" value="Update last item" style="visibility: hidden;"></td>
  
</center>
</div>
<table>
<label>Paid amount:</label>
<input type="number" name="amountpaid" id="amountpaid" value="0.00">
<input type="hidden" name="carttotal" id="carttotal" value="0.00">
<td>Goods Confirmed By:</td><td><input type="text" value="Cashier" id="collected" name="collected" ></td>
</table>
</form> 



    
<br/>
<br/>
<div id="totalTax"></div>
<div id="totalResult"></div>
<script type="text/javascript">
  document.write(sub);
</script>

<script>
function findProd(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;
            var inputBarco = row.querySelector('.thisbarco');
            // Get the price and quantity value and calculate the total
            var barcoValue = parseFloat(inputBarco.value);

            $("#live_search").val(barcoValue);
            $("#live_search").click();
        }
</script>

 

<script>
function updateTotal(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var priceInput = row.querySelector('.txtBuying');
            var qtyInput = row.querySelector('.txtQty');
            

            // Find the total span in the same row
            //var totalSpan = row.querySelector('.itemTotal');
            var totalSpan = row.querySelector('.txtAmount');
            

            // Get the price and quantity value and calculate the total
            var price = parseFloat(priceInput.value) || 0;
            var qty = parseFloat(qtyInput.value) || 0;
            var pricePerItem = parseFloat(qtyInput.value); // You can set the price per item here
            var total = price * pricePerItem;

            // Update the total span with the calculated total
            totalSpan.value = total;
            ttlsum.value = total;
            
        }
</script>

<script>
    function calculateTotal() {
      // Get all input fields with the class 'txtPrice' and txtQty
      var priceFields = document.getElementsByClassName('txtBuying');
      var qtyFields = document.getElementsByClassName('txtQty');
      var taxFields = document.getElementsByClassName('txtTax');
      var total = 0;
      var vat=0;

      // Loop through each input field and add its value to the total
      for (var i = 0; i < priceFields.length; i++) {
        var fieldValue = (parseFloat(priceFields[i].value))*(parseFloat(qtyFields[i].value));
        var taxValue = ((parseFloat(priceFields[i].value))*(parseFloat(qtyFields[i].value))/1.18)*(parseFloat(taxFields[i].value));
        if (!isNaN(fieldValue)) {
          total += fieldValue;
          vat += taxValue;
          
        }
      }

      // Display the total result
      
      document.getElementById('totalResult').innerHTML ="GRAND TOTAL: " + total;
      //document.getElementById('totalTax').innerHTML = "Total Tax : " + vat;
      totalNew=document.getElementById('totalResult').innerHTML;
      var overalsum=+total;
       cartsum=overalsum
      document.getElementById("carttotal").value=cartsum;
      //alert(totalNew);
    }
  </script>
  


<script>
function setValues(inputField) { // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var barcodeInput = row.querySelector('.txtBarcode');
            const descInput = row.querySelector('.txtDescription');
            var qtyInput = row.querySelector('.txtQty');

            
// Find the target input field within the same row
    const description = row.querySelector(".txtDescription");
    const price = row.querySelector(".txtPrice");
    const itemAmount = row.querySelector(".txtAmount");
    const quantity = row.querySelector(".txtQty");
    const discount = row.querySelector(".txtDiscount");
    const category = row.querySelector(".txtCategory");
    const buying = row.querySelector(".txtBuying");
    const taxGroup = row.querySelector(".txtTax");
    
    // Set the value of the target input field
 
    var itemName=productNew;
    var sellingPrice=1000;
    var itemQuantity=1;
    var discountAmount=0.00;
    var buyingPrice=850;
    var tax=0.18;
    var itemCategory="FOOD STUFFS";


    description.value = itemName; // You can modify this logic as needed
    price.value = sellingPrice;
    buying.value = buyingPrice;
    buying.value = buyingPrice;
    itemAmount.value = sellingPrice;
    quantity.value=itemQuantity;
    discount.value= discountAmount;
    taxGroup.value=tax;
    category.value=itemCategory;
    //targetField.value = event.target.value;

            

            
        }
</script>

  
</form>
 <h7 style="font-family:cambria; font-size:12px;"><?php print_r(" &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp         "."Active session :  ".$this->session->userdata('sname'). '   , User id:  '. $this->session->userdata('sid'). ' '. ' , System role: '. $this->session->userdata('role'). ' ' . '   , Inventory location/Branch detail:  '. $this->session->userdata('slocation') .'  , Current Date '. date("d/m/y" ." "));  ?></h7>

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
            $('#findsupplier').click();
            
            
        }
</script>
<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
