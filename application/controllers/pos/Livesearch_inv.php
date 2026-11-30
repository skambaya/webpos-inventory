<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Livesearch_inv extends CI_Controller {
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
//$this->db->where('location',$sessionlocation);
$this->db->where('invoice=',$input);
$query=$this->db->get('supplieraccount');
$result=$query->result_array();

if($query->num_rows()>0){


              
                $description=$result['0']['invoice'];

                 
$this->session->set_userdata('invoice_no',$result['0']['invoice']); 


$invoice_no=$this->session->userdata('invoice_no');
$GLOBALS['invoice_no'] = $invoice_no;

//echo "<pre>";
//print_r($result);

//Echoing table starts here
echo '
       <span style="color:red; font-size:8px;">&#10060;Duplicate number!</span> <!-- ❌ --> 
';
?>
<script>
    $('#save').prop('disabled', true);
    $('#save').hide();
</script>
<?php

}else{
     echo '
      <span style="color:green; font-size:9px;">&#10004;</span> <!-- ✓ -->
';
?>
<script>
    $('#save').prop('disabled', false);
    $('#save').show();
</script>

<?php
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

