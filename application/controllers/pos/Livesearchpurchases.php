<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchpurchases extends CI_Controller {
    public function index(){
         $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        $stock_limit=$this->session->userdata('stock_limit');
        $allert_value=$this->session->userdata('allert_value');

if(isset($_POST['input'])){
$input=$_POST['input'];
$this->db->where('status',"1");
//$this->db->where('stock >=',$stock_limit);
$this->db->where('location',$sessionlocation);
$this->db->where('barcode=',$input);
$query=$this->db->get('products');
$result=$query->result_array();

if($query->num_rows()>0){


                $id=$result['0']['id'];
                $productname=$result['0']['productname'];
                $barcode=$result['0']['barcode'];
                $description=$result['0']['description'];
                $category=$result['0']['category'];
                $tax=$result['0']['tax'];
                $selling_price=$result['0']['selling_price'];
                $buying_price=$result['0']['buying_price'];
                $expiry=$result['0']['expiry'];
                $stock=$result['0']['stock'];
                
                
$this->session->set_userdata('id',$result['0']['id']); 
$this->session->set_userdata('productname',$result['0']['productname']); 
$this->session->set_userdata('barcode',$result['0']['barcode']);      
$this->session->set_userdata('description',$result['0']['description']); 
$this->session->set_userdata('category',$result['0']['category']); 
$this->session->set_userdata('selling_price',$result['0']['selling_price']); 
$this->session->set_userdata('buying_price',$result['0']['buying_price']); 
$this->session->set_userdata('expiry',$result['0']['expiry']); 
$this->session->set_userdata('stock',$result['0']['stock']); 

$productname=$this->session->userdata('productname');
$GLOBALS['productname'] = $productname;

//echo "<pre>";
//print_r($result);

//Echoing table starts here
echo '<table class="table_search_control">
    <thead>
        <tr>
        <!--<th>Id</th>-->
        <th>Barcode</th>
        <th>Product Name</th>
        <!--<th>Description</th>-->
        <th>Class</th>
        <th>Tax</th>
        <th>Selling Price</th>
        <th>Cost price</th>
        <th>Available</th>
        <!--<th>Expiry</th>-->
        </tr>
    </thead>';
?>

<!--Table data here...-->

<tbody>
            <tr>
 <!--<td width="3"><input class="searched" id="inputproductid" type="text" value="<?php echo $id; ?>" disabled></td>-->
 <td><input class="searched_barcode" id="inputbarcode" type="text" value="<?php echo $barcode; ?>" disabled></td>
<td><input class="searched_name" id="inputproductname" type="text" value="<?php echo $productname; ?>" disabled></td>
 <!--<td><input class="searched" id="inputdescription" type="text" value="<?php echo $description; ?>" disabled></td>-->
   <td><input class="searched_category" id="inputcategory" type="text" size="2px" value="<?php echo $category; ?>" disabled></td>
   <td><input class="searched_tax" id="inputtax" type="text" value="<?php echo $tax; ?>" disabled></td>
   <td><input class="searched_price" id="inputselling_price" type="text" value="<?php echo $selling_price; ?>" disabled></td>
    <td><input class="searched_buying" id="inputbuying_price" type="text" value="<?php echo $buying_price; ?>" disabled></td>
    <td><input class="searched_stock" id="inputstock" type="text" value="<?php echo $stock; ?>" disabled></td>
    <!--<td><input class="searched" id="inputexpiry" type="text" value="<?php //echo $expiry; ?>" disabled></td>-->
                </tr>

<!--End of Table -->

<?php

}else{
     echo "<div class='text-danger text-center mt-3'>Product not found!</div>";
}
}else{
    print_r('Not supplied and KeyWord!');
}
}else{
 session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');   
}
}
}
?>

