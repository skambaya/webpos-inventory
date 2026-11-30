<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashsales extends CI_Controller {
    public function index(){
   

        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        /*
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==$prev_sale_no){$curr_sale_no=001;}
            else{$curr_sale_no=$prev_sale_no+1;}
           $curr_sale_no=$prev_sale_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';

            
            $stock_limit=$this->session->userdata('stock_limit');
            $till_no=$this->session->userdata('till_no');
            $allert_value=$this->session->userdata('allert_value');
            $printer_type=$this->session->userdata('printer_type');
            $this->load->view('billing/bill_definition');
      */
            
$this->db->select_max('sale_id');
$query= $this->db->get('receipts_summary');
$result=$query->result_array();
$prev_sale_no=($result['0']['sale_id']);
if(null==!$prev_sale_no){
$curr_sale_no=$prev_sale_no+1;
}else{$curr_sale_no=001;}  

$this->session->set_userdata('tin','999999999');
$this->session->set_userdata('name','SUNDRY DEBTOR');
$this->session->set_userdata('vrn','NIL');
$this->session->set_userdata('address','RESIDENT');
$this->session->set_userdata('telephone','NIL');
$this->session->set_userdata('status','ACTIVE');                  


$tin=$this->session->userdata('tin');
$name=$this->session->userdata('name');
$vrn=$this->session->userdata('vrn');
$address=$this->session->userdata('address');
$telephone=$this->session->userdata('telephone');
$status=$this->session->userdata('status');
$this->session->set_userdata('prev_inv',$prev_sale_no);
$this->load->view('billing/bill_definition_buyer');

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


//Start of shop cash billing

    public function shop_cash_billing(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        /*
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==$prev_sale_no){$curr_sale_no=001;}
            else{$curr_sale_no=$prev_sale_no+1;}
           $curr_sale_no=$prev_sale_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';

            
            $stock_limit=$this->session->userdata('stock_limit');
            $till_no=$this->session->userdata('till_no');
            $allert_value=$this->session->userdata('allert_value');
            $printer_type=$this->session->userdata('printer_type');
            $this->load->view('billing/bill_definition');
      */
            
$this->db->select_max('sale_id');
$query= $this->db->get('receipts_summary');
$result=$query->result_array();
$prev_sale_no=($result['0']['sale_id']);
if(null==!$prev_sale_no){
$curr_sale_no=$prev_sale_no+1;
}else{$curr_sale_no=001;}  

$this->session->set_userdata('tin','999999999');
$this->session->set_userdata('name','SUNDRY DEBTOR');
$this->session->set_userdata('vrn','NIL');
$this->session->set_userdata('address','RESIDENT');
$this->session->set_userdata('telephone','NIL');
$this->session->set_userdata('status','ACTIVE');                  


$tin=$this->session->userdata('tin');
$name=$this->session->userdata('name');
$vrn=$this->session->userdata('vrn');
$address=$this->session->userdata('address');
$telephone=$this->session->userdata('telephone');
$status=$this->session->userdata('status');
$this->session->set_userdata('prev_inv',$prev_sale_no);
$this->load->view('billing/shop_bill_definition_buyer');

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//End of Shop billing
public function goods_return(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below        
        //$result=$this->db->get('receipts_summary')->row();
            //Sale  id manipulation

           $query= $this->db->where('location',$sessionlocation); 
            $this->db->select_max('sale_id');
           $query= $this->db->get('return_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==$prev_sale_no){$curr_sale_no=001;}
            else{$curr_sale_no=$prev_sale_no+1;}
           $curr_sale_no=$prev_sale_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';

            
            $till_no=$this->session->userdata('till_no');
            $printer_type=$this->session->userdata('printer_type');
            $this->load->view('billing/goods_return');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}



//Starts of sales report 
public function sales_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
            $this->load->view('billing/salesreport_elevated');
            }else{$this->load->view('billing/salesreport');
        }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//End of sales report

//Start of returned sales report
public function returned_sales_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
            $this->load->view('billing/returnedsalesreport_elevated');
            }else{$this->load->view('billing/returned_salesreport');
        }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}
//End of returned sales report

public function location_list(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $query=$this->db->get('branches');
            $result['locationlist']=$query->result_array();
            if($query->num_rows()>0){
            $this->load->view('setting_definition/list_locations',$result);
            }else{echo "No location found!";}
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


public function receivable_reports(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('billing/elevated_received_payment_report');
            }else{$this->load->view('billing/received_payment_report');
        }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


    //List All sales session starts
        public function list_all_sales(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
             //Summation of all fields starts
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

            //echo or load your view below
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $query=$this->db->get('cashsales');
            $this->db->order_by('sale_id','DESC');
            $result['saleslist']=$query->result_array();
            $fromdate=$fromdate;
            $todate=$todate;
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all sales session ends


    //List All returned sales session starts
        public function list_all_returned_sales(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];

            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            
            //$this->db->where('location',$sessionlocation);
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();
            $fromdate=$fromdate;
            $todate=$todate;
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/returns_sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/returned_salesreport');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all returned sales session ends



    //List sales by date session starts
        public function sales_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
                //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        //$this->db->where('invoice!=','');
        $this->db->where('location',$sessionlocation);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
            $query=$this->db->get('cashsales');
            $this->db->order_by('sale_id','DESC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by location by date session ends


    //List returned sales by date session starts
        public function returned_sales_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
                //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        //$this->db->where('invoice!=','');
        $this->db->where('location',$sessionlocation);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
            $query=$this->db->get('returns');
            $this->db->order_by('sale_id','DESC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/returns_sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/returned_salesreport');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Returned sales by location by date session ends



    //List receivable by date by location session starts
        public function receivable_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
                //Summation of all fields starts

            $this->db->where('branch',$sessionlocation);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $this->db->select_sum('amount');
            $this->db->from('received_payment');
            $ttlsum= $this->db->get()->result_array();           
            $this->session->set_userdata('receivedamount',$ttlsum[0]['amount']);
            
            
            $this->db->where('branch',$sessionlocation);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $query=$this->db->get('received_payment');    
            $this->db->order_by('date','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            

            $this->db->where('branch',$sessionlocation);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/receivable_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/elevated_received_payment_report');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by receivable by date by location by date session ends



    //List receivable by date session starts
        public function receivable_by_employee_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $cashier=$_POST['employee'];
                //Summation of all fields starts

            $this->db->where('cashier',$cashier);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $this->db->select_sum('amount');
            $this->db->from('received_payment');
            $ttlsum= $this->db->get()->result_array();           
            $this->session->set_userdata('receivedamount',$ttlsum[0]['amount']);
            
            
            $this->db->where('cashier',$cashier);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $query=$this->db->get('received_payment');    
            $this->db->order_by('date','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            

            $this->db->where('cashier',$cashier);
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/receivable_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/elevated_received_payment_report');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by receivable by location by date session ends


     //List receivable all starts
        public function receivable_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];

                //Summation of all fields starts

       
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $this->db->select_sum('amount');
            $this->db->from('received_payment');
            $ttlsum= $this->db->get()->result_array();           
            $this->session->set_userdata('receivedamount',$ttlsum[0]['amount']);
            
            
            
            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            $query=$this->db->get('received_payment');    
            $this->db->order_by('date','DESC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            

            $this->db->where('date >=',$fromdate);
            $this->db->where('date <=',$todate);
            //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/receivable_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/elevated_received_payment_report');
            }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by receivable all session ends




    //List sales report for print starts
        public function sales_report_for_print(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $this->load->view('billing/sales_report_print',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales report for print ends


    //List sales by barcode by date session starts by location
        public function sales_by_barcode_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
                //$this->db->where('invoice!=','');
                $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode =',$barcode);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $this->db->order_by('sale_id','DESC');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by barcode by date session ends


    //List returned sales by barcode by date session starts by location
        public function returned_sales_by_barcode_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
                $this->db->where('invoice!=','');
                $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            $this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            $this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode =',$barcode);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->order_by('sale_id','DESC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/returns_sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/returned_salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Returned sales by barcode by date session ends

//List all sales all region by barcode by date

 public function sales_by_barcode_date_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations/branches";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
                //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
            $this->db->where('barcode =',$barcode);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->order_by('sale_id','DESC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            echo "  |  "."Product code :  ".$barcode;
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }


//End of sales by barcode by all regions by date


//List all retuned sales all region by barcode by date

 public function retuned_sales_by_barcode_date_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations/branches";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
                $this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            $this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            $this->db->where('invoice!=','');
            $this->db->where('barcode =',$barcode);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->order_by('sale_id','DESC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            echo "  |  "."Product code :  ".$barcode;
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }


//End of returned sales by barcode by all regions by date


    //List sales by category by date by location session starts
        public function sales_by_category_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
                $this->db->where('category =',$category);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','DESC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $dates=($category. "  Category: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by category by date by location session ends


 //List returned sales by category by date by location session starts
        public function returned_sales_by_category_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
            $this->db->where('location',$sessionlocation);
                $this->db->where('category =',$category);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();
            $dates=($category. "  Category: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/returns_sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/returned_salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //returned sales by category by date by location session ends



//List sales by category by date by all session starts
        public function sales_by_category_date_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('cashsales');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
                $this->db->where('category =',$category);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $this->db->order_by('sale_id','DESC');
            $result['saleslist']=$query->result_array();
            $dates=($category. "  Category: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            echo "  |  "."Category : ".$category;
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by category by date by all session ends


    //List returned sales by category by date by all session starts
        public function returned_sales_by_category_date_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('buying_amount'); 
            $this->db->from('returns');      
            $buyingamount= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buyingamount[0]['buying_amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('invoice!=','');
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
            //$this->db->where('invoice!=','');
                $this->db->where('category =',$category);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();
            $dates=($category. "  Category: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            echo "  |  "."Category : ".$category;
             //checking the existence first
            if($query->num_rows()>0){
            $this->load->view('billing/returns_sales_report_view',$result);
             }
            else{
                echo " No records found..!";
                $this->load->view('billing/returned_salesreport');
            }

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Returned sales by category by date by all session ends



//List sales by date starts
public function sales_report_by_date(){
//Checking session
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
                //$this->db->where('invoice!=','');
                $this->db->where('location',$sessionlocation);
        $this->db->where('date >=',$fromdate);
        $this->db->where('date <=',$todate);
            $query=$this->db->get('expenses');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_expenses',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses by date

//Start of loading frame
    //public function loadframe(){
        //$this->load->view('billing/embed_search');
  //echo "Frame Loaded";
    //}

//Start of Finding customer for cashsales receipt
public function find_customer(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //print($sessionlocation=$this->session->userdata('slocation'));
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==!$prev_sale_no){
            $curr_sale_no=$prev_sale_no+1;
           }else{
            $curr_sale_no=001; 
           }                    
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->load->view('billing/bill_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('pos/cashsales/index', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for cashsales receipt


        //Start of Finding shop customer for cashsales receipt
public function find_shop_customer(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //print($sessionlocation=$this->session->userdata('slocation'));
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==!$prev_sale_no){
            $curr_sale_no=$prev_sale_no+1;
           }else{
            $curr_sale_no=001; 
           }                    
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->load->view('billing/shop_bill_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('pos/cashsales/shop_cash_billing', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find shop customer customer for cashsales receipt




        //Start of Finding bill for GRN
public function find_bill(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //print($sessionlocation=$this->session->userdata('slocation'));
            //echo or load your view below
            //Sale  id manipulation                    
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $billno=$_POST['billno'];
        //echo $fullname;
        $this->db->where('sale_id',$billno);
        $this->db->where('amount !=',0);
        //$this->db->where('password',$password);
        $query=$this->db->get('cashsales');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $this->session->set_userdata('notfound',$billno);
            $name=$result['0']['c_name'];
            $this->session->set_userdata('tin',$result['0']['c_tin']);
            $this->session->set_userdata('name',$result['0']['c_name']);
            $this->session->set_userdata('vrn',$result['0']['c_vrn']);
            $this->session->set_userdata('address',$result['0']['c_address']);
            $this->session->set_userdata('billno',$result['0']['sale_id']);
            $this->session->set_userdata('invoiceno',$result['0']['invoice']);
            $this->session->set_userdata('stampno',$result['0']['stamp']);



            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $this->load->view('billing/goods_return_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Search bill number..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select Bill first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('pos/cashsales/goods_return', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Finding bill for GRN


//Start of Finding customer name for cashsales receipt
public function find_customer_name(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //print($sessionlocation=$this->session->userdata('slocation'));
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if(null==!$prev_sale_no){
            $curr_sale_no=$prev_sale_no+1;
           }else{
            $curr_sale_no=001; 
           }                    
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $cus_name=$_POST['cus_name'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->like('name',$cus_name);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->load->view('billing/bill_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('pos/cashsales/index', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for cashsales receipt



    //Start of Finding customer for invoice
public function find_customer_invoice(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if (null==!$prev_sale_no){
            $curr_sale_no=$prev_sale_no+1;
           }else{$curr_sale_no=001;}                
           //Invoice number manipulation
            $this->db->select_max('invoice');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['invoice']);
           if(null==!$prev_inv_no){
            $curr_inv_no=$prev_inv_no+1;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
        }
        else{$curr_inv_no=001;
        $this->session->set_userdata('curr_inv_no',$curr_inv_no);
    }
                 
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->session->set_userdata('prev_inv_no', $prev_inv_no);
            $this->load->view('billing/invoice_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/invoice_definition');
            redirect('pos/cashsales/index', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for invoice


         //Start of Finding customer for proforma
public function find_customer_proforma(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below

              //invoice number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('proforma_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['sale_id']);
          if(null==$prev_inv_no){
            $prev_inv_no=00;
            $curr_inv_no=001;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }else{$curr_inv_no=$prev_inv_no+1;
          $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }    
                   
                                      
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_inv_no);
            $this->session->set_userdata('prev_inv_no', $prev_inv_no);
            $this->load->view('billing/proforma_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/invoice_definition');
            redirect('pos/invoicing/proforma', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for proforma

        //Start of Finding customer name for invoice
public function find_customer_invoice_name(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           if (null==!$prev_sale_no){
            $curr_sale_no=$prev_sale_no+1;
           }else{$curr_sale_no=001;}                
           //Invoice number manipulation
            $this->db->select_max('invoice');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['invoice']);
           if(null==!$prev_inv_no){
            $curr_inv_no=$prev_inv_no+1;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
        }
        else{$curr_inv_no=001;
        $this->session->set_userdata('curr_inv_no',$curr_inv_no);
    }
                 
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $cus_name=$_POST['cus_name'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->like('name',$cus_name);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->session->set_userdata('prev_inv_no', $prev_inv_no);
            $this->load->view('billing/invoice_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/invoice_definition');
            redirect('pos/cashsales/index', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for invoice


        //Start of Finding customer name for proforma
public function find_customer_proforma_name(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
           //invoice number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('proforma_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['sale_id']);
          if(null==$prev_inv_no){
            $prev_inv_no=00;
            $curr_inv_no=001;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }else{$curr_inv_no=$prev_inv_no+1;
          $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }    
                  
                 
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $cus_name=$_POST['cus_name'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->like('name',$cus_name);
        //$this->db->where('password',$password);
        $query=$this->db->get('customer');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if customer is found, update existing data
            $name=$result['0']['name'];
            $this->session->set_userdata('tin',$result['0']['tin']);
            $this->session->set_userdata('name',$result['0']['name']);
            $this->session->set_userdata('vrn',$result['0']['vrn']);
            $this->session->set_userdata('address',$result['0']['address']);
            $this->session->set_userdata('telephone',$result['0']['telephone']);
            $this->session->set_userdata('status',$result['0']['status']);

            $tin=$this->session->userdata('tin');
            $name=$this->session->userdata('name');
            $vrn=$this->session->userdata('vrn');
            $address=$this->session->userdata('address');
            $telephone=$this->session->userdata('telephone');
            $status=$this->session->userdata('status');
            $this->session->set_userdata('prev_inv',$prev_inv_no);
            $this->session->set_userdata('prev_inv_no', $prev_inv_no);
            $this->load->view('billing/proforma_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/invoice_definition');
            redirect('pos/invoicing/proforma', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find customer customer for invoice


        //Start of Finding item by barcode
    public function find_barcode(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
        $barcode=$_POST['barcode'];
        $this->db->where('barcode',$barcode);
        $this->db->where('status',1);
        $query=$this->db->get('products');
        $result=$query->result_array();
        //checking the existence of the product first
        if($query->num_rows()>0){
            //if product is found
            $this->session->set_userdata('productname',$result['0']['productname']);
            $this->session->set_userdata('itembarcode',$result['0']['barcode']);
            $this->session->set_userdata('itemdescription',$result['0']['description']);
            $this->session->set_userdata('itemcategory',$result['0']['category']);
            $this->session->set_userdata('itemtax',$result['0']['tax']);
            $this->session->set_userdata('selling',$result['0']['selling_price']);
            $this->session->set_userdata('buying',$result['0']['buying_price']);


            $productname=$this->session->userdata('productname');
            $itembarcode=$this->session->userdata('itembarcode');
            $itemdescription=$this->session->userdata('itemdescription');
            $itemcategory=$this->session->userdata('itemcategory');
            $itemtax=$this->session->userdata('itemtax');
            $selling=$this->session->userdata('selling');
            $buying=$this->session->userdata('buying');
            //$this->load->view('billing/bill_definition_buyer');
            echo '<pre>';
            print_r($result);

        }
        else{
            //customer not found
            print_r('NOT FOUND!');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find item by barcode

        //Sending VFD sales invoice starts

        public function sendinvtovfd(){
            $bearer=$this->session->userdata('bearer');
            $active_business=$this->session->userdata('active_business');
            $vfd_serial=$this->session->userdata('vfd_serial');
            $vfd_api_url=$this->session->userdata('vfd_api_url');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // API endpoint
            $serial=$vfd_serial;
            $url = $vfd_api_url;
            $businessId = $active_business;
            // Headers
            $headers = [
                "Content-Type: application/json", $bearer,
                "x-active-business: $businessId"
            ];
             //Getting Data from the sales form and checking data availability
            $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/index', 'refresh');
}
else{//success data found code here
    $sessionname=$this->session->userdata('sname');
$sessionid=$this->session->userdata('sid');
$custom_menu=$this->session->userdata('smenu');
$sessionlocation=$this->session->userdata('slocation');
if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
    //Receipt number manipulation
    $this->db->select_max('sale_id');
    $query= $this->db->get('receipts_summary');
    $result=$query->result_array();
    $prev_sale_no=($result['0']['sale_id']);
    $curr_sale_no=$prev_sale_no+1;
    //echo or load your view below
    $this->load->helper('date');

    //Start getting variables from sales form
    $Barcode=$_POST['txtBarcode'];
    $Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Buyer_telephone=$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];



}
}
$items = []; // new array to hold all items
foreach ($Barcode as $key => $value) {
    $vatGroup=$Tax;
     switch ($Tax[$key]) {
         case '1':
             $vatGroup = "A";
             break;
         case '2':
          $vatGroup =  "B";
             break;
             case '3':
          $vatGroup =  "C";
             break;
             case '4':
          $vatGroup =  "D";
             break;
             case '5':
          $vatGroup =  "E";
             break;
         default:
            $vatGroup =  "A";
             break;
     }

    $items[] = [
        "id"       =>(string)$Barcode[$key],
        "name"     =>(string)$Productname[$key],
        "price"    =>(float)$Amount[$key],
        "qty"      =>(int)$Quantity[$key],
        
        "vatGroup" => (string)$vatGroup,

        "discount" => 0
    ]; 
}


            // Data payload
           $data = [
                "serial" => $serial,
                "referenceNumber"=>$curr_sale_no,
               
                
                 "items"  => $items,


                "customer" => [
                    "name" =>(string)$Buyer_name,
                    "mobile" =>(string)$Buyer_telephone,
                    "idType" => 1,
                    "idValue" =>(string)$Buyer_tin
                ],
                "payments" => [
                    [
                        "type" => "cash",
                        "amount" => $carttotal
                    ]
                ],
                "salesperson" => [
                    "id" =>(string)$sessionid,
                    "name" => (string)$Cashier
                ]
            ];

            // Init cURL
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            //Trying displaying array
            //echo json_encode($data, JSON_PRETTY_PRINT);
            //exit;


            // Execute
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                $response = json_encode(["error" => curl_error($ch)]);
            }

            curl_close($ch);

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    "http_code" => $httpcode,
                    "response" => json_decode($response, true)
                ], JSON_PRETTY_PRINT));

            //Decoding response into PHP variable
            $api_response=json_decode($response,true);

            
            //Make responses global
                        
            $GLOBALS['response_serial']=$api_response['device']['serial'];
            $GLOBALS['http_code']=$httpcode;
            $GLOBALS['response_dc']=$api_response['dc'];
            $GLOBALS['response_gc']=$api_response['gc'];
            $GLOBALS['response_zNumber']=$api_response['zNumber'];
            $GLOBALS['response_rctnum']=$api_response['rctnum'];
            $GLOBALS['response_rctvnum']=$api_response['rctvnum'];
            $GLOBALS['response_localTime']=$api_response['localTime'];
            $GLOBALS['response_localDate']=$api_response['localDate'];
            $GLOBALS['response_verificationLink']=$api_response['verificationLink'];
            $GLOBALS['response_referenceNumber']=$api_response['referenceNumber'];
            $GLOBALS['response_salesPerson']=$api_response['salesPerson'];
                   

           
            //End of creating all necessary data for vfd api
         $this->save_sales_invoice();

  
        }
    }

        //Sending VFD Sales invoice Ends

        //Sending VFD sales receipt starts

        public function sendrcttovfd(){
            $bearer=$this->session->userdata('bearer');
            $active_business=$this->session->userdata('active_business');
            $vfd_serial=$this->session->userdata('vfd_serial');
            $vfd_api_url=$this->session->userdata('vfd_api_url');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // API endpoint
            $serial=$vfd_serial;
            $url = $vfd_api_url;
            $businessId = $active_business;
            // Headers
            $headers = [
                "Content-Type: application/json", $bearer,
                "x-active-business: $businessId"
            ];
             //Getting Data from the sales form and checking data availability
            $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/index', 'refresh');
}
else{//success data found code here
    $sessionname=$this->session->userdata('sname');
$sessionid=$this->session->userdata('sid');
$custom_menu=$this->session->userdata('smenu');
$sessionlocation=$this->session->userdata('slocation');
if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
    //Receipt number manipulation
    $this->db->select_max('sale_id');
    $query= $this->db->get('receipts_summary');
    $result=$query->result_array();
    $prev_sale_no=($result['0']['sale_id']);
    $curr_sale_no=$prev_sale_no+1;
    //echo or load your view below
    $this->load->helper('date');

    //Start getting variables from sales form
    $Barcode=$_POST['txtBarcode'];
    $Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Buyer_telephone=$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];



}
}
$items = []; // new array to hold all items
foreach ($Barcode as $key => $value) {
    $vatGroup=$Tax;
     switch ($Tax[$key]) {
         case '1':
             $vatGroup = "A";
             break;
         case '2':
          $vatGroup =  "B";
             break;
             case '3':
          $vatGroup =  "C";
             break;
             case '4':
          $vatGroup =  "D";
             break;
             case '5':
          $vatGroup =  "E";
             break;
         default:
            $vatGroup =  "A";
             break;
     }

    $items[] = [
        "id"       =>(string)$Barcode[$key],
        "name"     =>(string)$Productname[$key],
        "price"    =>(float)$Amount[$key],
        "qty"      =>(int)$Quantity[$key],
        
        "vatGroup" => (string)$vatGroup,

        "discount" => 0
    ]; 
}


            // Data payload
           $data = [
                "serial" => $serial,
                "referenceNumber"=>$curr_sale_no,
               
                
                 "items"  => $items,


                "customer" => [
                    "name" =>(string)$Buyer_name,
                    "mobile" =>(string)$Buyer_telephone,
                    "idType" => 1,
                    "idValue" =>(string)$Buyer_tin
                ],
                "payments" => [
                    [
                        "type" => "cash",
                        "amount" => $carttotal
                    ]
                ],
                "salesperson" => [
                    "id" =>(string)$sessionid,
                    "name" => (string)$Cashier
                ]
            ];

            // Init cURL
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            //Trying displaying array
            //echo json_encode($data, JSON_PRETTY_PRINT);
            //exit;


            // Execute
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                $response = json_encode(["error" => curl_error($ch)]);
            }

            curl_close($ch);

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    "http_code" => $httpcode,
                    "response" => json_decode($response, true)
                ], JSON_PRETTY_PRINT));

            //Decoding response into PHP variable
            $api_response=json_decode($response,true);

            
            //Make responses global
                        
            $GLOBALS['response_serial']=$api_response['device']['serial'];
            $GLOBALS['http_code']=$httpcode;
            $GLOBALS['response_dc']=$api_response['dc'];
            $GLOBALS['response_gc']=$api_response['gc'];
            $GLOBALS['response_zNumber']=$api_response['zNumber'];
            $GLOBALS['response_rctnum']=$api_response['rctnum'];
            $GLOBALS['response_rctvnum']=$api_response['rctvnum'];
            $GLOBALS['response_localTime']=$api_response['localTime'];
            $GLOBALS['response_localDate']=$api_response['localDate'];
            $GLOBALS['response_verificationLink']=$api_response['verificationLink'];
            $GLOBALS['response_referenceNumber']=$api_response['referenceNumber'];
            $GLOBALS['response_salesPerson']=$api_response['salesPerson'];
                   

           
            //End of creating all necessary data for vfd api
         $this->save_shop_sales();

  
        }
    }

        //Sending VFD Sales receipt Ends

 //Sending VFD Cashsales receipt starts

        public function sendcashsaletovfd(){
            $bearer=$this->session->userdata('bearer');
            $active_business=$this->session->userdata('active_business');
            $vfd_serial=$this->session->userdata('vfd_serial');
            $vfd_api_url=$this->session->userdata('vfd_api_url');
        if ($this->input->server('REQUEST_METHOD') === 'POST') {

            // API endpoint
            $serial=$vfd_serial;
            $url = $vfd_api_url;
            $businessId = $active_business;
            // Headers
            $headers = [
                "Content-Type: application/json", $bearer,
                "x-active-business: $businessId"
            ];
             //Getting Data from the sales form and checking data availability
            $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/index', 'refresh');
}
else{//success data found code here
    $sessionname=$this->session->userdata('sname');
$sessionid=$this->session->userdata('sid');
$custom_menu=$this->session->userdata('smenu');
$sessionlocation=$this->session->userdata('slocation');
if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
    //Receipt number manipulation
    $this->db->select_max('sale_id');
    $query= $this->db->get('receipts_summary');
    $result=$query->result_array();
    $prev_sale_no=($result['0']['sale_id']);
    $curr_sale_no=$prev_sale_no+1;
    //echo or load your view below
    $this->load->helper('date');

    //Start getting variables from sales form
    $Barcode=$_POST['txtBarcode'];
    $Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Buyer_telephone=$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];



}
}
$items = []; // new array to hold all items
foreach ($Barcode as $key => $value) {
    $vatGroup=$Tax;
     switch ($Tax[$key]) {
         case '1':
             $vatGroup = "A";
             break;
         case '2':
          $vatGroup =  "B";
             break;
             case '3':
          $vatGroup =  "C";
             break;
             case '4':
          $vatGroup =  "D";
             break;
             case '5':
          $vatGroup =  "E";
             break;
         default:
            $vatGroup =  "A";
             break;
     }

    $items[] = [
        "id"       =>(string)$Barcode[$key],
        "name"     =>(string)$Productname[$key],
        "price"    =>(float)$Amount[$key],
        "qty"      =>(int)$Quantity[$key],
        
        "vatGroup" => (string)$vatGroup,

        "discount" => 0
    ]; 
}


            // Data payload
           $data = [
                "serial" => $serial,
                "referenceNumber"=>$curr_sale_no,
               
                
                 "items"  => $items,


                "customer" => [
                    "name" =>(string)$Buyer_name,
                    "mobile" =>(string)$Buyer_telephone,
                    "idType" => 1,
                    "idValue" =>(string)$Buyer_tin
                ],
                "payments" => [
                    [
                        "type" => "cash",
                        "amount" => $carttotal
                    ]
                ],
                "salesperson" => [
                    "id" =>(string)$sessionid,
                    "name" => (string)$Cashier
                ]
            ];

            // Init cURL
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

            //Trying displaying array
            //echo json_encode($data, JSON_PRETTY_PRINT);
            //exit;


            // Execute
            $response = curl_exec($ch);
            $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if (curl_errno($ch)) {
                $response = json_encode(["error" => curl_error($ch)]);
            }

            curl_close($ch);

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    "http_code" => $httpcode,
                    "response" => json_decode($response, true)
                ], JSON_PRETTY_PRINT));

            //Decoding response into PHP variable
            $api_response=json_decode($response,true);

            
            //Make responses global
                        
            $GLOBALS['response_serial']=$api_response['device']['serial'];
            $GLOBALS['http_code']=$httpcode;
            $GLOBALS['response_dc']=$api_response['dc'];
            $GLOBALS['response_gc']=$api_response['gc'];
            $GLOBALS['response_zNumber']=$api_response['zNumber'];
            $GLOBALS['response_rctnum']=$api_response['rctnum'];
            $GLOBALS['response_rctvnum']=$api_response['rctvnum'];
            $GLOBALS['response_localTime']=$api_response['localTime'];
            $GLOBALS['response_localDate']=$api_response['localDate'];
            $GLOBALS['response_verificationLink']=$api_response['verificationLink'];
            $GLOBALS['response_referenceNumber']=$api_response['referenceNumber'];
            $GLOBALS['response_salesPerson']=$api_response['salesPerson'];
                   

           
            //End of creating all necessary data for vfd api
         $this->save_sales();

  
        }
    }

        //Sending VFD CashSales receipt Ends


//Start of Saving cash sales

public function save_sales(){
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/index', 'refresh');
}
else{
$sessionname=$this->session->userdata('sname');
$sessionid=$this->session->userdata('sid');
$custom_menu=$this->session->userdata('smenu');
$sessionlocation=$this->session->userdata('slocation');
if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
    //Receipt number manipulation
    $this->db->select_max('sale_id');
    $query= $this->db->get('receipts_summary');
    $result=$query->result_array();
    $prev_sale_no=($result['0']['sale_id']);
    $curr_sale_no=$prev_sale_no+1;
    //echo or load your view below
    $this->load->helper('date');
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];


//Calling global variables
            $response_serial=$GLOBALS['response_serial'] ?? null;
            $response_dc=$GLOBALS['response_dc'] ?? null;
            $response_gc=$GLOBALS['response_gc'] ?? null;
            $response_zNumber=$GLOBALS['response_zNumber'] ?? null;
            $response_rctnum=$GLOBALS['response_rctnum'] ?? null;
            $response_rctvnum=$GLOBALS['response_rctvnum'] ?? null;
            $response_localTime=$GLOBALS['response_localTime'] ?? null;
            $response_localDate=$GLOBALS['response_localDate'] ?? null;
            $response_verificationLink=$GLOBALS['response_verificationLink'] ?? null;
            $response_referenceNumber=$GLOBALS['response_referenceNumber'] ?? null;
            $response_salesPerson=$GLOBALS['response_salesPerson'] ?? null;
            $response_http_code=$GLOBALS['http_code'] ?? null;




            foreach ($Barcode as $key => $value) {
                //Computing vat amount
                 $vat_amount=(($Amount[$key]/1.18)*0.18);
     switch ($Tax[$key]) {
         case '3':
             $vat_amount = 0;
             break;
         case '5':
          $vat_amount = 0;
             break;
           case 'A':
          $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
          case 'B':
          $vat_amount=0;
             break;
             case 'E':
          $vat_amount = 0;
             break;
             case '1':
           $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
             case 'D':
          $vat_amount = 0;
             break;
         default:
            $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
     }

                //updating stock                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];

                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$soldqty,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>$vat_amount,
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key],
                'response_serial'=>$response_serial,
                'response_referenceNumber'=>$response_referenceNumber,
                'response_dc'=>$response_dc,
                'response_rctnum'=>$response_rctnum,
                'response_rctvnum'=>$response_rctvnum,
                'response_localTime'=>$response_localTime,
                'response_verificationLink'=>$response_verificationLink,
                'http_code'=>$response_http_code
             

                
            );
$logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           
           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}

//Getting the sum from cashsales table
           $this->db->where('sale_id',$Sale_id);
           $this->db->where('stamp',$stamp);
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $cart_amount= $this->db->get()->result_array();
            $carttotalamount=$cart_amount[0]['amount'];

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
$pldata=array(
         'trdate'=>$sale_date,
         'cr'=>$amountpaid,
         'dr'=>"",
         'particulars'=>"Sales Income",
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->db->insert('pl',$pldata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_receipt_for_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving cash sales

//Start of Saving shop cash sales

public function save_shop_sales(){
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/shop_cash_billing', 'refresh');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];


//Calling global variables
            $response_serial=$GLOBALS['response_serial'] ?? null;
            $response_dc=$GLOBALS['response_dc'] ?? null;
            $response_gc=$GLOBALS['response_gc'] ?? null;
            $response_zNumber=$GLOBALS['response_zNumber'] ?? null;
            $response_rctnum=$GLOBALS['response_rctnum'] ?? null;
            $response_rctvnum=$GLOBALS['response_rctvnum'] ?? null;
            $response_localTime=$GLOBALS['response_localTime'] ?? null;
            $response_localDate=$GLOBALS['response_localDate'] ?? null;
            $response_verificationLink=$GLOBALS['response_verificationLink'] ?? null;
            $response_referenceNumber=$GLOBALS['response_referenceNumber'] ?? null;
            $response_salesPerson=$GLOBALS['response_salesPerson'] ?? null;
            $response_http_code=$GLOBALS['http_code'] ?? null;

            foreach ($Barcode as $key => $value) {
             //Computing VAT amount
                 $vat_amount=(($Amount[$key]/1.18)*0.18);
     switch ($Tax[$key]) {
         case '3':
             $vat_amount = 0;
             break;
         case '5':
          $vat_amount = 0;
             break;
           case 'A':
          $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
          case 'B':
          $vat_amount=0;
             break;
             case 'E':
          $vat_amount = 0;
             break;
             case '1':
           $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
             case 'D':
          $vat_amount = 0;
             break;
         default:
            $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
     }
             
                //updating stock 
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];

                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$soldqty,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>$vat_amount,
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key],
                'response_serial'=>$response_serial,
                'response_referenceNumber'=>$response_referenceNumber,
                'response_dc'=>$response_dc,
                'response_rctnum'=>$response_rctnum,
                'response_rctvnum'=>$response_rctvnum,
                'response_localTime'=>$response_localTime,
                'response_verificationLink'=>$response_verificationLink,
                'http_code'=>$response_http_code

                
            );
$logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}

//Getting the sum from cashsales table
           $this->db->where('sale_id',$Sale_id);
           $this->db->where('stamp',$stamp);
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $cart_amount= $this->db->get()->result_array();
            $carttotalamount=$cart_amount[0]['amount'];

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
$pldata=array(
         'trdate'=>$sale_date,
         'cr'=>$amountpaid,
         'dr'=>"",
         'particulars'=>"Sales Income",
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->db->insert('pl',$pldata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_shop_receipt_for_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/shop_cash_billing', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving shop cash sales


//Start of Saving shop cash sales without printing

public function save_shop_sales_no_print(){
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/shop_cash_billing', 'refresh');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];

            foreach ($Barcode as $key => $value) {
                //updating stock
    if($Tax[$key]=='3' Or $Tax[$key]=='5' Or $Tax[$key]=='E'){
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];

                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$soldqty,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key]

                
            );

$logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}else{
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
               if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$soldqty,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key]
                
            );

$logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}
}

//Getting the sum from cashsales table
           $this->db->where('sale_id',$Sale_id);
           $this->db->where('stamp',$stamp);
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $cart_amount= $this->db->get()->result_array();
            $carttotalamount=$cart_amount[0]['amount'];

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$carttotalamount,
         'due'=>($carttotalamount-$carttotalamount),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
$pldata=array(
         'trdate'=>$sale_date,
         'cr'=>$amountpaid,
         'dr'=>"",
         'particulars'=>"Sales Income",
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->db->insert('pl',$pldata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        //redirect('pos/cashsales/find_shop_receipt_for_printing');
        //redirect to shopping cart pageredirect('pos/cashsales/shop_cash_billing', 'refresh');
        redirect('pos/cashsales/shop_cash_billing', 'refresh');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/shop_cash_billing', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving shop cash sales without printing


//Start of Saving goods returned

public function save_gr(){
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$Barcode Or null==$Productname Or null==$Selling_price)
        {
        //echo "Empty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
   redirect('pos/cashsales/goods_return', 'refresh');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->where('sale_id',$this->session->userdata('billno'));
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$Sale_id=$this->session->userdata('billno');
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$_POST['invoice'];
$collected=$_POST['collected'];
$invoiceno=$this->session->userdata('invoiceno');
$stampno=$this->session->userdata('stampno');

            foreach ($Barcode as $key => $value) {
    if($Tax[$key]=='3' Or $Tax[$key]=='5' Or $Tax[$key]=='E'){
                
                //Updating stock starts
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock+$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //Updating stock ends
                 
                //Updating debt starts                
               //MOVED TO THE END
                //Updating debts ends

   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$Quantity[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected
                
            );

 $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>$Quantity[$key],
                'productout'=>0,
                'comment'=>"Return",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('returns',$data);
           $this->db->insert('returnsummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
           
       $setzero=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>0,
                'quantity'=>0,
                'amount'=>0,
                'buying_price'=>0,
                'buying_amount'=>0,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected
                
            );     
                 $itembarcode=$value;
                 $this->db->where('sale_id',$Sale_id);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);

           $this->db->update('cashsales',$setzero);
           $this->db->update('salesummary',$setzero);

}else{
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock+$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$Quantity[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected
                
            );

    $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>$Quantity[$key],
                'productout'=>0,
                'comment'=>"Return",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );

           $this->db->insert('returns',$data);
           $this->db->insert('returnsummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

           $setzero=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>0,
                'quantity'=>0,
                'amount'=>0,
                'buying_price'=>0,
                'buying_amount'=>0,
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'location'=>$sessionlocation,
                'collected_by'=>$collected
                
            );     
                 $itembarcode=$value;
                 $this->db->where('sale_id',$Sale_id);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);

           $this->db->update('cashsales',$setzero);
           $this->db->update('salesummary',$setzero);

}
//Updating debt starts                
                $this->db->where('location',$sessionlocation);
                $this->db->where('stamp',$stampno);
                $dbt=$this->db->get('customeraccount');
                $curr_dbt=$dbt->result_array();
                $actual_dbt=$curr_dbt['0']['salessum'];
                $actual_due=$curr_dbt['0']['due'];
                $updated_dbt=-($Quantity[$key]*$Selling_price[$key])+$actual_dbt;
                $updated_due=-($Quantity[$key]*$Selling_price[$key])+$actual_due;

                $this->db->where('location=',$sessionlocation);
                $this->db->where('stamp=',$stampno);
                $this->db->set('salessum',$updated_dbt);
                $this->db->set('due','amountpaid',0.00);
                $this->db->set('amountpaid',0.00);
                $this->db->update('customeraccount');
                //Updating debts ends
}

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_address,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotal,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'invoice'=>$Sale_id,
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotal,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('return_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_grn_for_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/goods_return', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving goods return



 //Start of Saving sales invoice

public function save_sales_invoice(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('billing/bill_definition');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$invdate=$_POST["invdate"];
if(null==!$invdate){
$sale_date=$invdate;
}else{$sale_date=date('Y-m-d');}

$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$this->session->userdata('prev_inv_no')+1;
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];

//Calling global variables
            $response_serial=$GLOBALS['response_serial'] ?? null;
            $response_dc=$GLOBALS['response_dc'] ?? null;
            $response_gc=$GLOBALS['response_gc'] ?? null;
            $response_zNumber=$GLOBALS['response_zNumber'] ?? null;
            $response_rctnum=$GLOBALS['response_rctnum'] ?? null;
            $response_rctvnum=$GLOBALS['response_rctvnum'] ?? null;
            $response_localTime=$GLOBALS['response_localTime'] ?? null;
            $response_localDate=$GLOBALS['response_localDate'] ?? null;
            $response_verificationLink=$GLOBALS['response_verificationLink'] ?? null;
            $response_referenceNumber=$GLOBALS['response_referenceNumber'] ?? null;
            $response_salesPerson=$GLOBALS['response_salesPerson'] ?? null;
            $response_http_code=$GLOBALS['http_code'] ?? null;

            foreach ($Barcode as $key => $value) {
                //Computing vat amount
                 $vat_amount=(($Amount[$key]/1.18)*0.18);
     switch ($Tax[$key]) {
         case '3':
             $vat_amount = 0;
             break;
         case '5':
          $vat_amount = 0;
             break;
           case 'A':
          $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
          case 'B':
          $vat_amount=0;
             break;
             case 'E':
          $vat_amount = 0;
             break;
             case '1':
           $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
             case 'D':
          $vat_amount = 0;
             break;
         default:
            $vat_amount=(($Amount[$key]/1.18)*0.18);
             break;
     }

                //Updating stock                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                //$updated_stock=$itemstock-$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$Quantity[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>$vat_amount,
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'invoice'=>$invoice,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key],
                'response_serial'=>$response_serial,
                'response_referenceNumber'=>$response_referenceNumber,
                'response_dc'=>$response_dc,
                'response_rctnum'=>$response_rctnum,
                'response_rctvnum'=>$response_rctvnum,
                'response_localTime'=>$response_localTime,
                'response_verificationLink'=>$response_verificationLink,
                'http_code'=>$response_http_code
                
            );
  $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );

           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}
//Getting the sum from cashsales table
           $this->db->where('sale_id',$Sale_id);
           $this->db->where('stamp',$stamp);
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $cart_amount= $this->db->get()->result_array();
            $carttotalamount=$cart_amount[0]['amount'];

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotalamount-$amountpaid),
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotalamount-$amountpaid),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);
$pldata=array(
         'trdate'=>$sale_date,
         'cr'=>$amountpaid,
         'dr'=>"",
         'particulars'=>"Sales Income",
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->db->insert('pl',$pldata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_invoice_for_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving sales invoice

//Start of Saving pos sales invoice

public function save_pos_sales_invoice(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('billing/bill_definition');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address')." , Tel:".$this->session->userdata('telephone');
$Sale_id=$curr_sale_no;
$invdate=$_POST["invdate"];
if(null==!$invdate){
$sale_date=$invdate;
}else{$sale_date=date('Y-m-d');}

$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$this->session->userdata('prev_inv_no')+1;
$collected=$_POST['collected'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];

            foreach ($Barcode as $key => $value) {
    if($Tax[$key]=='3' Or $Tax[$key]=='5' Or $Tax[$key]=='E'){
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }
                //$updated_stock=$itemstock-$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$Quantity[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'invoice'=>$invoice,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key]
                
            );
     $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}else{
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];                
                if($itemstock>=$Quantity[$key]){
                    $soldqty=$Quantity[$key];
                $updated_stock=$itemstock-$Quantity[$key];
                }
                else
                    {
                    $soldqty=$itemstock;
                    $updated_stock=0;
                }

                //$updated_stock=$itemstock-$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Selling_price[$key]*$soldqty,
                'buying_price'=>$Buying_price[$key],
                'buying_amount'=>$Buying_price[$key]*$Quantity[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'invoice'=>$invoice,
                'location'=>$sessionlocation,
                'collected_by'=>$collected,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key]
                
            );

        $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>$soldqty,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Sales",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );

           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}
}
//Getting the sum from cashsales table
           $this->db->where('sale_id',$Sale_id);
           $this->db->where('stamp',$stamp);
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $cart_amount= $this->db->get()->result_array();
            $carttotalamount=$cart_amount[0]['amount'];

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotalamount-$amountpaid),
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);
$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotalamount,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotalamount-$amountpaid),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);
$pldata=array(
         'trdate'=>$sale_date,
         'cr'=>$amountpaid,
         'dr'=>"",
         'particulars'=>"Sales Income",
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
        $this->db->insert('pl',$pldata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_invoice_for_pos_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving pos sales invoice


//Start of Saving proforma invoice

public function save_proforma_invoice(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('billing/proforma_definition');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('proforma_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['sale_id']);
          if(null==$prev_inv_no){
            $prev_inv_no=00;
            $curr_inv_no=001;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }else{$curr_inv_no=$prev_inv_no+1;
          $this->session->set_userdata('curr_inv_no',$curr_inv_no);
      }          

            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$Sale_id=$curr_inv_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$this->session->userdata('prev_inv_no')+1;

            foreach ($Barcode as $key => $value) {

                //print_r($updated_stock);
            if($Tax[$key]=='3' Or $Tax[$key]=='5' Or $Tax[$key]=='E'){
                 $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'invoice'=>$invoice,
                'location'=>$sessionlocation
                
            );
            }else{
                
   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a",
                'stamp'=>$stamp,
                'invoice'=>$invoice,
                'location'=>$sessionlocation
                
            );

            }


           $this->db->insert('proforma',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotal,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);

$customeraccountdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date,
         'salessum'=>$carttotal,
         'stamp'=>$stamp,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'invoice'=>$invoice,
         'cashier'=>$sessionname,
         'invoice'=>$invoice,
         'location'=>$sessionlocation
);
        $this->db->insert('proforma_summary',$buyerdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('pos/cashsales/find_proforma_for_printing');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        //redirect('pos/cashsales/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving proforma invoice


//Fetching the current receipt for previewing
 public function find_receipt_for_printing(){
        $this->load->model('UserCheck');
        $this->load->library('ciqrcode');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('receipt_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('response_verificationLink',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('response_rctvnum',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('title',"SALES ORDER");
            $dates="";            
            $this->session->set_userdata('dates',$dates);

            // Start output buffering
 ob_start();
 $Sale_id=$this->session->userdata('sale_id');
 $params['data'] = $result['saleslist'][0] ?? null;
 $params['level'] = 'H';
 $params['size'] = 10;
 // Define save path (make sure the folder is writable)
 $params['savename'] = FCPATH . 'assets/qrcodes/qr_'.$Sale_id.'.png'; 
if($params['data']==!null){
    $this->ciqrcode->generate($params);}
 

 $this->load->view('billing/receipt_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current receipt for previewing



    //Fetching the current shop receipt for previewing
 public function find_shop_receipt_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $this->load->library('ciqrcode');
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('receipt_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"SALES ORDER");
            $this->session->set_userdata('response_verificationLink',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('response_rctvnum',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('response_http_code',$result['saleslist']['0'] ?? null);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
           $this->load->library('ciqrcode');

// Start output buffering
ob_start();
$Sale_id=$this->session->userdata('sale_id');
$params['data'] = $result['saleslist'][0] ?? null;
$params['level'] = 'H';
$params['size'] = 10;
// Define save path (make sure the folder is writable)
 $params['savename'] = FCPATH . 'assets/qrcodes/qr_'.$Sale_id.'.png'; 
if($params['data']==!null){
    $this->ciqrcode->generate($params);}

$this->load->view('billing/shop_receipt_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current shop receipt for previewing


    //Find receipt to reprint
    public function find_receipt_for_reprint($Sale_id=''){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('Sale_id=',$Sale_id);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('Sale_id=',$Sale_id);
            //$this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('Sale_id=',$Sale_id);
            //$this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('Sale_id=',$Sale_id);
            //$this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('receipt_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"SALES ORDER");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/receipt_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

    //End of finding receipt for reprinting


    //Fetching the current grn for previewing
 public function find_grn_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('invoice_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"CREDIT NOTE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/grn_receipt_preview',$result);
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current grn for previewing

//Fetching the current invoice for previewing
 public function find_invoice_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('invoice_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"TAX INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->session->set_userdata('response_verificationLink',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('response_rctvnum',$result['saleslist']['0'] ?? null);
            $this->session->set_userdata('response_http_code',$result['saleslist']['0'] ?? null);
            $this->load->library('ciqrcode');

// Start output buffering
ob_start();
$Sale_id=$this->session->userdata('sale_id');
$params['data'] = $result['saleslist'][0] ?? null;
$params['level'] = 'H';
$params['size'] = 10;
// Define save path (make sure the folder is writable)
 $params['savename'] = FCPATH . 'assets/qrcodes/qr_'.$Sale_id.'.png'; 
if($params['data']==!null){
    $this->ciqrcode->generate($params);}

            $this->load->view('billing/invoice_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current Invoice for previewing


//Fetching the current invoice for pos previewing
 public function find_invoice_for_pos_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('invoice_location',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"TAX INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/pos_invoice_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current Invoice for pos previewing


    //Fetching the current proforma for previewing
 public function find_proforma_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('proforma');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('proforma');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('proforma');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('proforma');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PROFORMA INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/proforma_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current proforma for previewing



     //Fetching the current proforma for print
 public function preview_proforma_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('proforma');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('proforma');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('proforma');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('proforma');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PROFORMA INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/proforma_print_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current proforma for printing


         //Fetching the current proforma for pos print
 public function pos_preview_proforma_for_printing(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('proforma');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('proforma');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('proforma');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('proforma');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PROFORMA INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/pos_proforma_print_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current proforma for printing



    //Start of receipt printing

    public function preview_receipt(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']); 
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']); 

            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array(); 
            if($query->num_rows()>0){ 
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('cashierlocation',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"SALES ORDER");
        
            $dates="";            
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/receipt_print',$result); 
            }else{$dates="Previous action was not possible!";
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/salesreport_elevated',$result);}
           

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of receipt printing


    //Start of credit note for printing
    public function preview_credit_note(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('returns');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);  
            
                        
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('returns');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']); 
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('returns');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']); 

            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('returns');
            $result['saleslist']=$query->result_array(); 
            if($query->num_rows()>0){ 
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('cashierlocation',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"CREDIT NOTE");
        
            $dates="";            
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/grn_receipt_print',$result); 
            }else{$dates="Previous action was not possible!";
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/salesreport_elevated',$result);}
           

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of CREDIT NOTE printing



    //Start of shop receipt printing

    public function preview_shop_receipt(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']); 
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']); 

            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array(); 
            if($query->num_rows()>0){ 
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('cashierlocation',$result['saleslist']['0']['location']);
            $this->session->set_userdata('title',"SALES ORDER");
        
            $dates="";            
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/shop_receipt_print',$result); 
            }else{$dates="Previous action was not possible!";
            $this->session->set_userdata('dates',$dates);
                $this->load->view('billing/salesreport_elevated',$result);}
           

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of shop receipt printing


    //Start of pos invoice printing

    public function preview_pos_invoice(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('invoice',$result['saleslist']['0']['invoice']);
            $this->session->set_userdata('title',"TAX INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/pos_invoice_print',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of pos invoice printing

    //Start of invoice printing

    public function preview_invoice(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');

        
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('invoice',$result['saleslist']['0']['invoice']);
            $this->session->set_userdata('title',"TAX INVOICE");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/invoice_print',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of invoice printing

}
