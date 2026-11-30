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
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="<?php echo base_url().'jquery-3.7.0.js'?>" ></script>
  <script src="<?php echo base_url().'jquery.min.js.js'?>" ></script>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'billing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'navigation.css'?>">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Billing Definition</title>
  <script type="text/javascript">
    $(document).ready(function(){
        var html= '<tr><td><input class="txtBarcode" type="text" id="txtBarcode" name="txtBarcode[]" required="" autocomplete="off" readonly></td><td><input class="txtProductname" type="text" id="txtProductname" name="txtProductname[]" required="" autocomplete="off" size="50" readonly></td><td><input class="txtPrice" step="0.01" type="number" id="txtPrice" name="txtPrice[]" required="" autocomplete="off" size="6" value="0" oninput="updateTotal(this)" onclick="calculateTotal()"></td><td><input class="txtQty" step="0.01" type="number" id="txtQty" name="txtQty[]" required="" value="1" autocomplete="off" size="3" oninput="updateTotal(this)" onclick="calculateTotal()"></td><td><input class="txtAmount" type="number" id="txtAmount" step="0.01" name="txtAmount[]" required="" autocomplete="off" size="6" readonly></td><!--<td><span class="itemTotal">0</span></td>--><td><input class="txtDiscount" step="0.01" type="number" id="txtDiscount" name="txtDiscount[]" autocomplete="off" size="0" ></td><td><input class="txtAvailable" step="0.01" type="number" id="txtAvailable" name="txtAvailable[]" readonly autocomplete="off" size="0" ></td><td><input class="txtTax" type="text" id="txtTax" name="txtTax[]" required="" autocomplete="off" readonly></td><td><input class="txtBuying" type="number" id="txtBuying" step="0.01" name="txtBuying[]" required="" autocomplete="off" size="6" readonly></td><td><input class="txtCategory" type="text" id="txtCategory" name="txtCategory[]" required="" autocomplete="off" size="10" readonly></td><td><input class="txtUom" type="text" id="txtUom" name="txtUom[]" required="" autocomplete="off" size="10" readonly></td><td><input class="txtPcs" type="text" id="txtPcs" name="txtPcs[]" required="" autocomplete="off" size="10" readonly></td><td><input class="txtBatch" type="text" id="txtBatch" name="txtBatch[]" required="" autocomplete="off" size="10" readonly></td><td><input class="txtExpiry" type="text" id="txtExpiry" name="txtExpiry[]" required="" autocomplete="off" size="10" readonly></td><td><input class="btn-done" type="button" name="done" id="done" value="Update"  onclick="calculateTotal()"></td><td><input class="button btn-warning" type="button" name="remove" id="remove" value="X"  onclick="calculateTotal()"></td></tr>';
      
      
      var sub=0;
      var x = 1;
        $("#add").click(function(){
          setVariables();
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

$("#searchresult").css("display","none");
$("#live_search").val('');
$("#live_search").focus();
  });

        $("#table_field").on('click','#remove',function(){
          $(this).closest('tr').remove();
        });
      });
   </script>
<script>
  function setVariables(){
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

        var inputAvail=$("#inputstock").val();
        availNew=inputAvail;

        amountNew=sellingNew*1;


        var inputUom=$("#inputuom").val();
        uomNew=inputUom;

        var inputPcs=$("#inputpcs").val();
        pcsNew=inputPcs;

        var inputBatch=$("#inputbatch").val();
        batchNew=inputBatch;

        var inputExpiry=$("#inputexpiry").val();
        expiryNew=inputExpiry;

        calculateTotal();

   }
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
             $(".txtAvailable:last").val(availNew);

             $(".txtUom:last").val(uomNew);
             $(".txtPcs:last").val(pcsNew);
             $(".txtBatch:last").val(batchNew);
             $(".txtExpiry:last").val(expiryNew);

  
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
<div class="container-cashsales">
      <h7 style="font-family:monospace;">Previous Transaction No: <?php print_r($this->session->userdata('prev_inv'));  ?></h7>
      <h1>CASH SALE</h1>
      <h5>Bill to:</h5>
 <div id="find_box">
      <div class="find_customers_tin">
<form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer/'; ?>">
      <input type="text" id="tin" class="find_cus_tin" name="tin" placeholder="Enter customer TIN" required><input type="submit" class="btn-find" value="Find"  name="findcustomer" id="findcustomer"> 
      </form>
      <div id="searchresultcustomer" name="searchresultcustomer"></div>
    </div>
      <div class="find_customers_name"  style="visibility:hidden;">
      <form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer_name/'; ?>">
      <input type="text" id="cus_name" class="find_cus_name" name="cus_name" placeholder="Enter customer NAME" required><input type="submit" class="btn-find" value="Find"> 
      </form>
    </div>
  </div>
    <div class="cart">
      <div class="customer">
      <h5>Customer Information</h5>
      Customer Name &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('name');?></b> <br/>
      Customer Address &nbsp:&nbsp<b><?php echo $this->session->userdata('address'). ", Tel: ". $this->session->userdata('telephone');?> </b><br/>
      Customer TIN &nbsp &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('tin'); ?></b><br/>
      Customer VRN &nbsp &nbsp:&nbsp<b><?php echo $this->session->userdata('vrn');?></b><br/>
      <br/>
      <hr>
    </div>
    <!-- LiveSearch area starts here-->
    <table><tbody><td><div class="search">
<h4 class="headbarcode">Product Barcode</h4>
<input type="text" class="form-control" name="live_search" id="live_search" autocomplete="off" placeholder="Barcode....">

</div></td><td><div class="search">

<h4 class="headproductname">Product Name</h4>
<input type="text" class="form-control" id="live_search_name" autocomplete="off" placeholder="Item name...." align="right">
</div></td> </tbody></table>
<input class="btn-add" type="button" name="add" id="add" value="Add"><input class="btn-add" type="button" name="select" id="select" value="Select">

    
  <div id="searchresult"></div>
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

        url:"<?php echo base_url(); ?>pos/Livesearch",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        setVariables();
        if(barcodeNew ==null || productNew ==null){
        alert('Product not found!');
        $('#live_search').val('');
        }else{ 
        $("#searchresult").css("display","block");
        //$("#live_search").val('');        
        $("#add").css('visibility','visible');
         $("#add").click();
        $("#table_field").append(html);
        }
        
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

        url:"<?php echo base_url(); ?>pos/Livesearch",
        method:"POST",
        data:{input:input},

        success:function(data){
        $("#searchresult").html(data);
        setVariables();
        if(barcodeNew ==null || productNew ==null){
        alert('Product not found!');
        $('#live_search').val('');
        }else{ 
        $("#searchresult").css("display","block");
        //$("#live_search").val('');        
        $("#add").css('visibility','visible');
         $("#add").click();
        $("#table_field").append(html);
        }
        
        }


        });
      }else{

        $("#searchresult").css("display","none");
      }


        });
    });
  </script>

  <!-- checking duplicates starts-->
  <button id="addItemBtn">Add Item</button>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $('#addItemBtn').click(function () {
    setVariables();
    let barcodeNew = $('#live_search').val(); // You can change this to test

    let exists = false;

    $('#table_field tbody tr').each(function () {
      let barcode = $(this).find('td.txtBarcode').text().trim();
      if (barcode === barcodeNew) {
        exists = true;
        return false; // stop loop
      }
    });

    if (exists) {
      alert("Row exists");
    } else {
      alert("New data");
    }
  });
</script>


  <!--checking duplicates ends-->

  <script type="text/javascript">
    $(document).ready(function(){
      $("#add").css('visibility','hidden');
        $("#live_search_name").keyup(function(){
      var input=$(this).val();
      //alert(input);
      if(input !=""){
        $.ajax({

        url:"<?php echo base_url(); ?>pos/Livesearchname",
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

      <h3>Shopping Cart</h3>
      <form class="insert-form" id="insert-form" method="post" action='<?php echo base_url().'pos/Cashsales/save_sales/'?>' autocomplete="off" formtarget="_blank">  
<div class="input-field">
<div style="overflow-x:auto;">

<table id="table_field" class="table_field">
<th class="tdBarcode">Barcode</th>
<th class="tdProductname">Product name</th>
<th class="tdPrice">Price</th>
<th class="tdQty">Qty</th>
<th class="tdAmount">Amount</th>
<th class="tdDiscount"></th>
<th class="tdStock"></th>
<th class="tdVat"></th>
<th class="tdBuying"></th>
<th class="tdClass"></th>
<th class="tdUom"></th>
<th class="tdPcs"></th>
<th class="tdBatch">Batch</th>
<th class="tdExpiry">Expiry</th>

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
</div>
<center>
  <td><input type="button" class="btn-save" name="refresh_total" id="refresh_total" onclick="calculateTotal()" value="Refresh/SubTotal"></td>
  <td><input class="btn-save" type="submit" name="save" id="save" value="Save transaction"></td>
  <td><input type="button" class="btn-add" id="setthevalues" value="Update last item" style="visibility: hidden;"></td>
</center>
</div>
<div style="overflow-x:auto;">
<table>
<label>Invoice No: </label><input type="text" value="CashSale"  id="invoice" name="invoice" >
<label>Paid amount:</label>
<input type="number" name="amountpaid" id="amountpaid" value="0.00">
<td><input readonly value="0" hidden id="carttotal" name="carttotal" ></td></td>
<td><input readonly value="0" class="date"  id="datestamp" name="datestamp" ></td></td>
<td><input readonly value="0" hidden id="timestamp" name="timestamp" ></td></td>
<td class="collected">Collected By:</td><td><input type="text" value="Customer" id="collected" name="collected" ></td>
</table>
</div>
</form> 
    
<br/>
<br/>
<div id="totalTax"></div>
<div id="totalResult"></div>
<script type="text/javascript">
  document.write(sub);
</script>
<script>
function updateTotal(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var priceInput = row.querySelector('.txtPrice');
            var qtyInput = row.querySelector('.txtQty');
            var stkInput = row.querySelector('.txtAvailable');
            

            // Find the total span in the same row
            //var totalSpan = row.querySelector('.itemTotal');
            var totalSpan = row.querySelector('.txtAmount');
            

            // Get the price and quantity value and calculate the total
            var price = parseFloat(priceInput.value) || 0;
            var qty = parseFloat(qtyInput.value) || 0;
            var avai = parseFloat(stkInput.value) || 0;           

                       
            var pricePerItem = parseFloat(qtyInput.value); // You can set the price per item here
            var total = price * pricePerItem;
            var diff=avai-qty;
              
            if(diff<0){
           
            alert('Available stock is : '+avai+ ' .Please reduce the quantity, Otherwise the quantity specified will not be honored!');
          }else{ 
          //alert('Good');
          }

            // Update the total span with the calculated total
            totalSpan.value = total;
            ttlsum.value = total;
            
        }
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
            $('#findcustomer').click();            
            
        }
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
    function calculateTotal() {
      // Get all input fields with the class 'txtPrice' and txtQty
      var priceFields = document.getElementsByClassName('txtPrice');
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
      //alert(new Date());
      var overalsum=+total;
      cartsum=overalsum
      document.getElementById("carttotal").value=cartsum;
      document.getElementById("amountpaid").value=cartsum;
       stamp=new Date();
      document.getElementById("datestamp").value=stamp;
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

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
