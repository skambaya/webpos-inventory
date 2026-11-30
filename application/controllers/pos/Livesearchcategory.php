<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearchcategory extends CI_Controller{
    public function index(){
         $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){


if(isset($_POST['input'])){
$input=$_POST['input'];
$this->db->where('status',"active");
$this->db->like('category',$input);
$query=$this->db->get('category');
$result=$query->result_array();

if($query->num_rows()>0){
$result=$query->result_array();
?>

<table class="table_search_loc">
    <thead>
        <tr>
        <th class="searched_name">Category name</th>
        </tr>
    </thead>
<tbody>
<?php
$id=$result['0']['id'];
$categoryname=$result['0']['category'];


                echo "<tr>
    <td><input type='text' id='thiscategory' readonly  class='thiscategory'".'onClick="getCategory(this)"'. "value=$categoryname >"."</td>
     </tr>";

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

