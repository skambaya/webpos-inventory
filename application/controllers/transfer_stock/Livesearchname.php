<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchname extends CI_Controller {
    public function index(){
         $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //--------------------
if(isset($_POST['input'])){
$input=$_POST['input'];
//$this->db->select('*');
//$this->db->from('products');
$this->db->where('status',"1");
$this->db->where('location',$sessionlocation);
$this->db->like('productname',$input);
//$query=$this->db->get();
//$query="SELECT * FROM products WHERE productname = '{$input}'";
//$query="SELECT * FROM products WHERE productname LIKE '{$input}%'";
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

         $this->session->set_userdata('id',$result['0']['id']); 
         $this->session->set_userdata('productname',$result['0']['productname']); 
         $this->session->set_userdata('barcode',$result['0']['barcode']);      
         $this->session->set_userdata('description',$result['0']['description']); 
         $this->session->set_userdata('category',$result['0']['category']); 
         $this->session->set_userdata('selling_price',$result['0']['selling_price']); 
         $this->session->set_userdata('buying_price',$result['0']['buying_price']); 
         $this->session->set_userdata('expiry',$result['0']['expiry']); 

         $productname=$this->session->userdata('productname');
         $GLOBALS['productname'] = $productname;

    ?>
<?php 
/*
echo "ID is : " .$id;
echo "Barcode is : " .$barcode;
echo "Product name is : " .$productname;
echo "Description is : " .$description;
echo "Item is : " .$category;
echo "Item is : " .$tax;
echo "Item is : " .$selling_price;
echo "Item is : " .$buying_price;
echo "Item is : " .$expiry;
*/
 ?>

<table class="table_search_control">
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
    </thead>
        <tbody>
            <tr>
 <!--<td width="3"><input class="searched" id="inputproductid" type="text" value="<?php echo $id; ?>" disabled></td>-->
 <td><input class="searched" id="inputbarcode" type="text" value="<?php echo $barcode; ?>" disabled></td>
<td><input class="searched" id="inputproductname" type="text" value="<?php echo $productname; ?>" disabled></td>
 <!--<td><input class="searched" id="inputdescription" type="text" value="<?php echo $description; ?>" disabled></td>-->
   <td><input class="searched" id="inputcategory" type="text" value="<?php echo $category; ?>" disabled></td>
   <td><input class="searched" id="inputtax" type="text" value="<?php echo $tax; ?>" disabled></td>
   <td><input class="searched" id="inputselling_price" type="text" value="<?php echo $selling_price; ?>" disabled></td>
    <td><input class="searched" id="inputbuying_price" type="text" value="<?php echo $buying_price; ?>" disabled></td>
    <!--<td><input class="searched" id="inputexpiry" type="text" value="<?php //echo $expiry; ?>" disabled></td>-->
                </tr>
          <!--
            <?php
               while($row=mysqli_fetch_array($result)){
                $id=$id;
                $productname=$productname;
                $barcode=$barcode;
                $description=$description;
                $category=$category;
                $selling_price=$selling_price;
                $buying_price=$buying_price;
                $expiry=$expiry;
                

                ?> -->
                
                




                <?php

                echo "Barcode: " . $id;
                echo "<br>";
                echo "name: " . $productname;
                echo "<br>";
                echo "age: " . $description;
                echo "<br>";
                echo "country: " . $category;
                echo "<br>";
                echo "email: " . $selling_price;
                echo "<br>";
                echo "occupation: " . $buying_price;

                $myitemname=$productname;


              }
             ?>
        </tbody>
</table>  
//----------------------------------------------



//------------------------------------------------


       <?php

                 $myVarName=array($productname,$selling_price);
                $thename=$productname;
                $GLOBALS['z'] = $myVarName[0];
                $GLOBALS['y'] = $myVarName[1];
                   ?>
                 <?php echo "<pre>";?>
                 <?php print_r($myVarName);?>
                 <?php if(isset($myVarName)){echo "Is set okay"; $GLOBALS['z'];  } ?>
                 <?php echo $GLOBALS['z']; ?>
                 <script>
   
                 </script>
                 
                  
                  

 
    


<?php
    
    

}else{
    echo "<div class='text-danger text-center mt-3'>Product not found!</div>";
}
}

            //-------------------
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }
  }
}