<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchname extends CI_Controller{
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
$this->db->where('stock >',$stock_limit);
$this->db->where('location',$sessionlocation);
$this->db->like('productname',$input);
$query=$this->db->get('products');
$result=$query->result_array();


if($query->num_rows()>0 And $result['0']['stock']> $stock_limit){
$result['cartlist']=$query->result_array();
?>
<div style="overflow-x:auto;">
<table id="table_search_prod" class="table_search_prod">
    <thead>
        <tr>
        <!--<th>Id</th>-->
        <th class="thebarcode">Barcode</th>
        <th>Product Name</th>
        <th class="theclass">Category</th>
        <th class="thetax">Tax</th>
        <th>Selling Price</th>
        <th class="thebuying">Buying</th>
        <th class="thexpiry">Expiry</th>
        <th class="stock">stock</th>
        <th class="batch">batch</th>
        <th class="uom">uom</th>
        <th class="pcs">pcs</th>
        </tr>
    </thead>
<tbody>
<?php
foreach($result['cartlist'] as $key =>$value){
                $idn=$value['id'];
                $barcoden=$value['barcode'];
                $productnamen=$value['productname'];                
                $descriptionn=$value['description'];
                $categoryn=$value['category'];
                $taxn=$value['tax'];
                $selling_pricen=$value['selling_price'];
                $buying_pricen=$value['buying_price'];
                $stockn=$value['stock'];
                $expiryn=$value['expiry'];                
                $batch=$value['batch'];
                $uom=$value['uom'];
                $pcs=$value['pcs'];


                echo "<tr>
    <td><input type='text' readonly class='thisbarco'".'onClick="findProd(this)"'. "value=$barcoden>"."</td>
       <td><input type='text' readonly class='thisprod'".'onClick="findProd(this)"'. "value='$productnamen' >"."</td>    
    <td><input type='text' readonly class='thiscate'".'onClick="findProd(this)"'. "value='$categoryn' >"."</td>
    <td><input type='text' readonly class='thistax'".'onClick="findProd(this)"'. "value=$taxn >"."</td>
    <td><input type='text' readonly class='thisselling'".'onClick="findProd(this)"'. "value=$selling_pricen >"."</td>
    <td><input type='text' readonly class='thisbuying'".'onClick="findProd(this)"'. "value=$buying_pricen >"."</td>
    <td><input type='text' readonly class='thisexpiry'".'onClick="findProd(this)"'. "value=$expiryn >"."</td>
    <td><input type='text' readonly class='thisstock'".'onClick="findProd(this)"'. "value=$stockn >"."</td>
    <td><input type='text' readonly class='thisbatch'".'onClick="findProd(this)"'. "value=$batch >"."</td>
    <td><input type='text' readonly class='thisuom'".'onClick="findProd(this)"'. "value=$uom >"."</td>
    <td><input type='text' readonly class='thispcs'".'onClick="findProd(this)"'. "value=$pcs >"."</td>
     </tr>";
      }
     ?>
  </tbody>
</table>
</div>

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

