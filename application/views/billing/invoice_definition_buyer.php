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
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/billing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Invoice Definition</title>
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

        qty=1;

        calculateGrandTotal();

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
      <h7 style="font-family:monospace;">Previous Transaction No: <?php print_r($this->session->userdata('prev_inv'));  ?> Previous Invoice No: <?php print_r($this->session->userdata('prev_inv_no'));  ?></h7>
      <div class="cashsale"><h1>SALES INVOICE</h1></div>
      <div class="billto"><h5>Invoice to:</h5>
      <div id="find_box">
      <div class="find_customers_tin">
<form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer_invoice/'; ?>">
      <input type="text" id="tin" class="find_cus_tin" name="tin" placeholder="Enter customer TIN" required><input type="submit" class="btn-find" value="Find"  name="findcustomer" id="findcustomer"> 
      </form></div>
      <div id="searchresultcustomer" name="searchresultcustomer"></div>
    </div>
      <div class="find_customers_name"  style="visibility:hidden;">
      <form id="find" name="find" method="post" action="<?php echo base_url().'pos/Cashsales/find_customer_invoice_name/'; ?>">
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
<input type="text" class="form-control" name="live_search" id="live_search" autocomplete="off" placeholder="Search....">

</div></td><td><div class="search">

<h4>Product Name</h4>
<input type="text" class="form-control" id="live_search_name" autocomplete="off" placeholder="Search...." align="right">
</div></td> </tbody></table>
<button class="btn-add" name="addItemBtn" id="addItemBtn">Add</button><input class="btn-add" type="button" name="select" id="select" value="Select">

    
  <div id="searchresult"></div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  


  

<!-- LiveSearch area Ends here-->

      <h3>Shopping Cart</h3>
      <form class="insert-form" id="insert-form" method="post" action='<?php echo base_url().'pos/Cashsales/save_sales_invoice/'?>' autocomplete="off" formtarget="_blank">  
<div class="input-field">
<div style="overflow-x:auto;">
<table id="table_field" class="table_field">
<thead>
    <tr>
      <th>Code</th>
      <th>Item Name</th>
      <th>Price</th>
      <th>Tax</th>
<th>Qty</th>
<th>Amount</th>
<th>+/-%&nbsp</th>
<th>Uom&nbsp&nbsp</th>
<th>Pcs&nbsp&nbsp</th>
<th>Batch&nbsp&nbsp</th>
<th>Group</th>
<th></th>
<th>Expiry</th>
<th></th>
<th>Actions</th>
<th></th>
</tr>
</thead>
<tbody>

    <!-- New rows will be added here -->
  </tbody>
</table>
</div>
<center>
  <td><input type="button" class="btn-add" name="refresh_total" id="refresh_total" onclick="calculateTotal()" value="Refresh/SubTotal"></td>
  <td><input class="btn-save" type="submit" name="save" id="save" value="Print Invoice"></td>
    <td><input class="btn-save" type="submit" name="save" id="save" value="Fiscalize" formaction='<?php echo base_url().'pos/Cashsales/sendinvtovfd/'?>'></td>
  <td><input type="button" class="btn-add" id="setthevalues" value="Update last item" style="visibility: hidden;"></td>
</center>
</div>
<div style="overflow-x:auto;">
<table>
<label for="image">Invoice date:</label><br/>
<input type="date" class="date" name="invdate" id="invdate" placeholder="Invoice date"><br/>
<label>Invoice No: </label><input type="text" value="CashSale"  id="invoice" name="invoice" >
<label>Paid amount:</label>
<input type="number" name="amountpaid" id="amountpaid" value="0.00">
<td><input type="text" id="carttotal" name="carttotal" readonly></td></td>
<td><input readonly value="0" class="date"  id="datestamp" name="datestamp" ></td>
<td><input readonly value="0" hidden id="timestamp" name="timestamp" ></td>
<td class="collected">Collected By:</td><td><input type="text" value="Customer" id="collected" name="collected" ></td>
</table>
</form> 
</div>

    
<br/>
<br/>
<div id="totalTax"></div>
<div id="totalResult"></div>
  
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
      $("#addItemBtn").css('visibility','hidden');
        $("#live_search").keypress(function(event){
          var keycode=event.keyCode || event.which;
          if(keycode=='13'){
            //alert('enter key');
       let searchValue = $('#live_search').val().trim();
  if (searchValue === "") {
    alert("Please enter a search value before adding an item.");
    return; // Abort appending
  }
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
        $("#addItemBtn").css('visibility','visible');
          $('#addItemBtn').click();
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
      $("#addItemBtn").css('visibility','hidden');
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
        $("#addItemBtn").css('visibility','visible');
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
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $('#addItemBtn').click(function () {
  let searchValue = $('#live_search').val().trim();
  if (searchValue === "") {
    alert("Please enter a search value before adding an item.");
    return; // Abort appending
  }

  // Simulated data (normally you'd fetch this from server based on `searchValue`)
  let qtyToAdd = 1;
  

  let found = false;

  $('#table_field tbody tr').each(function () {
    let barcode = $(this).find('.txtBarcode').text().trim();
    if (barcode === barcodeNew) {
      let qtyInput = $(this).find('.txtQty');
      let currentQty = parseInt(qtyInput.val()) || 0;
      let qtyStock = $(this).find('.txtAvailable');
      let currentStock = parseInt(qtyStock.val()) || 0;

      let stockTest=currentStock - currentQty;
      if(stockTest > 0){ 
        qtyInput.val(currentQty + qtyToAdd);
       $("#addItemBtn").css('visibility','hidden');
      found = true;
      return false;
      }else{
      alert('Available stock can not be exceeded!');
      found = true;
      return false;
    }
      
    }
  });

  if (!found) {
    $('#table_field tbody').append(`
     <tr>
<td class="txtBarcode" hidden>${barcodeNew}</td>
<td><input name="txtBarcode[]" id="txtBarcode" class="txtBarcode" value="${barcodeNew}" readonly></td>
<td><input class="txtProductname" id="txtProductname" name="txtProductname[]" value="${productNew}" readonly></td>
<td><input type="number" class="txtPrice" name="txtPrice[]" id="txtPrice" value="${sellingNew}" min="0" style="width: 80px;" ></td>
<td><input type="number" name="txtTax[]" id="txtTax" class="txtTax" value="${taxNew}" min="0" style="width: 80px;" readonly></td>
<td><input type="number" name="txtQty[]"  id="txtQty" class="txtQty" value="${qty}" step="0.01" min="0" style="width: 60px;"  oninput="checkStock(this)" ></td>
<td><input class="txtAmount" name="txtAmount[]" id="txtAmount"  value="${sellingNew}" readonly></td>
<td><input class="txtDiscount" name="txtDiscount[]" id="txtDiscount"  value="0.00" contenteditable></td>
<td><input class="txtUom"  name="txtUom[]" id="txtUom"  value="${uomNew}" readonly></td>
<td><input class="txtPcs"  name="txtPcs[]" id="txtPcs"  value="${pcsNew}" readonly></td>
<td><input class="txtBatch" name="txtBatch[]"  id="txtBatch"  value="${batchNew}" readonly></td>
<td><input class="txtCategory" name="txtCategory[]"  id="txtCategory"  value="${categoryNew}" readonly></td>
<td><input class="txtBuying" name="txtBuying[]" id="txtBuying"  value="${buyingNew}" readonly></td>
<td><input class="txtExpiry" name="txtExpiry[]" id="txtExpiry"  value="${expiryNew}" readonly></td>
<td><input class="txtAvailable" name="txtAvailable[]" id="txtAvailable"  value="${availNew}" readonly></td>
<td><input class="btn-done" type="button" name="done" id="done" value="Update"  onclick="calculateGrandTotal()"></td>
<td><input class="button btn-warning" type="button" name="remove" id="remove" value="X"  onclick="calculateGrandTotal()"></td>
      </tr>
    `);
  }

  calculateGrandTotal();
  clearValues();
    barcodeNew="";
});

</script>

<script type="text/javascript">
  function clearValues(){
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
  }
</script>


  <!--checking duplicates ends-->

  <script type="text/javascript">
    $(document).ready(function(){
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
        $("#addItemBtn").css('visibility','visible');
         
        }


        });
      }else{

        $("#searchresult").css("display","none");
      }


        });
    });
  </script>
<script>
document.getElementById('insert-form').addEventListener('submit', function () {
  this.querySelector('button[type="submit"]').disabled = true;
});

const form = document.getElementById('insert-form');
  const submitBtn = document.getElementById('save');

  submitBtn.addEventListener('click', function(event) {
    if (event.shiftKey || event.ctrlKey) {
      event.preventDefault();
      alert("This action is not allowed...!");
    }
  });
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

<script type="text/javascript">
  $(document).on('input', '.txtQty, .txtPrice', function () {

  calculateGrandTotal();
});
</script>
  
  <script>
function checkStock(inputField) {
            // Get the row containing the input field
            var row = inputField.parentElement.parentElement;

            // Find the price and quantity input field in the same row
            var qtyInput = row.querySelector('.txtQty');
            var stkInput = row.querySelector('.txtAvailable');
            

            // Get the price and quantity value and calculate the total
            var qty = parseFloat(qtyInput.value) || 0;
            var avai = parseFloat(stkInput.value) || 0;           

            var diff=avai-qty;
              
            if(diff<0){
            $(':focus').val(avai);
            alert('Available stock is : '+avai+ ' .Please reduce the quantity, Otherwise the quantity specified will not be honored!');
            




          }else{ 
          //alert('Good');
          }

            
        }
</script>

<script>
    function calculateGrandTotal() {
  let grandTotal = 0;

  $('#table_field tbody tr').each(function () {
    let qty = parseFloat($(this).find('.txtQty').val()) || 0;
    let price = parseFloat($(this).find('.txtPrice').val()) || 0;
    let total = qty * price;

    // Set the row total
    $(this).find('.txtAmount').val(total.toFixed(2));

    grandTotal += total;
  });
   
  $('#carttotal').val(grandTotal.toFixed(2));
  stamp=new Date();
  document.getElementById("datestamp").value=stamp;
}

  </script>

  <script type="text/javascript">
     $("#table_field").on('click','#remove',function(){
          $(this).closest('tr').remove();
          calculateGrandTotal();
        });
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
<script type="text/javascript">
 document.getElementById('insert-form').addEventListener('keydown',function(event){
if (event.key==='Enter'){
event.preventDefault();
}
});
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


<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
