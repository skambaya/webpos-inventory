<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchlocation extends CI_Controller{
    public function index(){
         $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){


if(isset($_POST['input'])){
$input=$_POST['input'];
$this->db->like('branch_name',$input);
$query=$this->db->get('branches');
$result=$query->result_array();

if($query->num_rows()>0){
$result['branchlist']=$query->result_array();
?>

<table class="table_search_loc">
    <thead>
        <tr>
        <th class="searched_name">Branch name</th>
        <th class="searched_address">Branch address</th>
        <th class="searched_code">Branch code</th>
        </tr>
    </thead>
<tbody>
<?php
foreach($result['branchlist'] as $key =>$value){
$id=$result['0']['id'];
$locationname=$result['0']['branch_name'];
$locationaddress=$result['0']['branch_location'];
$locationcode=$result['0']['branch_id'];
$this->session->set_userdata('locationname',$locationname);

                echo "<tr>
    <td><input type='text' readonly class='thisbranch'".'onClick="findBranch(this)"'. "value=$locationname >"."</td>
    <td><input type='text' readonly class='thisaddress'".'onClick="findBranch(this)"'. "value=$locationaddress >"."</td>
    <td><input type='text' readonly class='thiscode'".'onClick="findBranch(this)"'. "value=$locationcode >"."</td>
     </tr>";
      }
     ?>
  </tbody>
</table>


<!--End of Table -->

<?php

}else{
     echo "<div class='text-danger text-center mt-3'>Location not found!</div>";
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

