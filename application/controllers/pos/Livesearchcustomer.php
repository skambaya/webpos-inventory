<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchcustomer extends CI_Controller{
    public function index(){
         $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        
if(isset($_POST['t_input'])){
$input=$_POST['t_input'];
$this->db->where('status',"1");
$this->db->like('name',$input);
$query=$this->db->get('customer');
$result=$query->result_array();
if($query->num_rows()>0){

//echo "<pre>";
//print_r($result);
$result['customerlist']=$query->result_array();
?>

<table class="table_customer_search">
    <thead>
        <tr>
        <th>Customer Tin</th>
        <th>Customer Vrn</th>
        <th>Customer Name</th>
        <th>Address</th>
        <th>Telephone</th>

        </tr>
    </thead>
<tbody>
    <?php 
foreach($result['customerlist'] as $key =>$value){
    $tinn=$value['tin'];
    $vrnn=$value['vrn'];
    $namen=$value['name'];
    $addressn=$value['address'];
    $telephonen=$value['telephone'];
    echo "<tr>
    <td><input type='text' readonly class='thistin'".'onClick="findCust(this)"'. "value=$tinn >"."</td>
    <td><input type='text' readonly class='thisvrn'".'onClick="findCust(this)"'. "value=$vrnn >"."</td>
    <td><input type='text' readonly class='thisname'".'onClick="findCust(this)"'. "value='$namen' >"."</td>
    <td><input type='text' readonly class='thisaddress'".'onClick="findCust(this)"'. "value='$addressn' >"."</td>
    <td><input type='text' readonly class='thistelephone'".'onClick="findCust(this)"'. "value='$telephonen' >"."</td>
     </tr>";
}


    ?>
 </tbody>
</table>


<?php

}
else{echo "Customer not found..!";}

}
else{echo "Nothing supplied for searching a customer!";}

//..............


}

}
?>