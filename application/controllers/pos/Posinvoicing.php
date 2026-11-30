<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posinvoicing extends CI_Controller {
    public function index(){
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
$this->session->set_userdata('prev_inv_no', $prev_inv_no);
$this->load->view('billing/pos_invoice_definition_buyer');


    
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


public function debt_pay($invoice_no=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        $this->db->where('location',$sessionlocation);
        $this->db->where('invoice',$invoice_no);
        $query=$this->db->get('customeraccount');
        $result=$query->result_array();
        $this->session->set_userdata('due_details',$result['0']);



            //echo or load your view below
            $msg= "Invoice number:" . $invoice_no;
             $this->session->set_userdata('msg',$msg);
            $this->session->set_userdata('invoice_no',$invoice_no);
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice',$invoice_no);
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $this->load->view('billing/debt_inv_payment',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


//Debit invoice view starts
public function debt_view($invoice_no=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below

                      
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('invoice=',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
           $this->db->where('invoice=',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('invoice=',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('invoice=',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('invoice','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            if($query->num_rows()>0){
             $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('curr_inv_no',$result['saleslist']['0']['invoice']);
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $this->session->set_userdata('invoice_location',$result['saleslist']['0']['location']);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            
            $this->load->view('billing/invoice_preview',$result);
            }else
            {
                echo "Invoice details not found!";
                $this->load->view('billing/debtorsreport');
        }
            
           

            //$this->load->view('billing/debt_inv_view');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}
}

//Debt invoice view ends

public function proforma(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
             //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('proforma_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['sale_id']);
          if(null==$prev_inv_no){
            $prev_inv_no=0;
            $curr_sale_no=001;
          }else{$curr_inv_no=$prev_inv_no+1;}    
            $this->load->view('billing/proforma_definition');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//Proforma View starts
public function prof_view($proforma_no=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below

                      
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
         $sessionlocation=$this->session->userdata('slocation');
        $invoice=$this->session->userdata('prev_inv_no');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('invoice=',$proforma_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('proforma');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
           $this->db->where('invoice=',$proforma_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('proforma');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('invoice=',$proforma_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('proforma');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('invoice=',$proforma_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('invoice','ASC');
            $query=$this->db->get('proforma');
            $result['saleslist']=$query->result_array();
            if($query->num_rows()>0){
            $this->session->set_userdata('c_name',$result['saleslist']['0']['c_name']); 
            $this->session->set_userdata('c_address',$result['saleslist']['0']['c_address']); 
            $this->session->set_userdata('c_tin',$result['saleslist']['0']['c_tin']); 
            $this->session->set_userdata('c_vrn',$result['saleslist']['0']['c_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('curr_inv_no',$result['saleslist']['0']['invoice']);
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['sale_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['sale_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('invoice_location',$result['saleslist']['0']['location']);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            
            //$this->load->view('billing/invoice_preview',$result);
            $this->load->view('billing/proforma_preview',$result);
            //$this->load->view('billing/proforma_print_preview',$result);
            }else
            {
                echo "Invoice details not found!";
                $this->load->view('billing/proforma_report');
        }
            
           

            //$this->load->view('billing/debt_inv_view');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}
}
//Proforma View Ends



public function payment_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $this->load->view('billing/invoicesreport');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


public function debtors_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('billing/debtorsreport_elevated');
            }else{$this->load->view('billing/debtorsreport');
        }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

public function proforma_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('billing/proformareport');
            }else{$this->load->view('billing/proformareport');
        }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}



//List All debts session starts
        public function list_all_debtors(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        //$sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
            

            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

            
            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            

            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
             $this->db->select_sum('due');
            $this->db->from('customeraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         


            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $query=$this->db->get('customeraccount');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/debtors_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all debts session ends


//List debts by date session starts
        public function list_debtors_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
         echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                //Summation of all fields starts
             //$this->db->where('invoice !=',"CashSale");
             $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

             
            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('due');
            $this->db->from('customeraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('customeraccount');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>".$fromdate . " To : ". $todate. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/debtors_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all debts by date session ends





//List proforma by Date by TIN starts
        public function list_proforma_by_date_by_tin(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$sessionlocation;
       }else{$sessionlocation=$this->session->userdata('slocation');}
         echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $cus_tin=$_POST['cus_tin'];
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('salessum'); 
            $this->db->from('proforma_summary');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

             
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('amountpaid'); 
            $this->db->from('proforma_summary');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('due');
            $this->db->from('proforma_summary');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

           
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('proforma_summary');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>".$fromdate . " To : ". $todate. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/proforma_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//List proforma by Date by TIN ends

//List all proformas starts
public function list_proforma_all(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$sessionlocation;
       }else{$sessionlocation=$this->session->userdata('slocation');}
         echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts

                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('salessum'); 
            $this->db->from('proforma_summary');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

            $this->db->where('location',$sessionlocation); 
            $this->db->select_sum('amountpaid'); 
            $this->db->from('proforma_summary');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('due');
            $this->db->from('proforma_summary');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

            
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('proforma_summary');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining". " To : ". "Now". "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/proforma_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//List all proformas ends



    //List proforma by date session starts
        public function list_proforma_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$sessionlocation;
       }else{$sessionlocation=$this->session->userdata('slocation');}
         echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('salessum'); 
            $this->db->from('proforma_summary');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

             
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('amountpaid'); 
            $this->db->from('proforma_summary');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('due');
            $this->db->from('proforma_summary');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

           
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('proforma_summary');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>".$fromdate . " To : ". $todate. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/proforma_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all proforma by date session ends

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
            $this->load->view('billing/pos_invoice_definition_buyer');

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




//List debts by date by customer session starts
        public function list_debtors_by_date_by_customer(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $cus_tin=$_POST['cus_tin'];
                //Summation of all fields starts
            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('due');
            $this->db->from('customeraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

            //$this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$cus_tin);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('customeraccount');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>".$fromdate . " To : ". $todate. "   Customer TIN: ".$cus_tin."</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/debtors_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all debts by date by customer session ends



//List debts by date by status session starts
        public function list_debtors_by_date_by_status(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $status=$_POST['status'];
                //Summation of all fields starts
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where($status,0);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['salessum']);

            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where($status,0);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where($status,0);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
             $this->db->select_sum('due');
            $this->db->from('customeraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         

            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->where('location',$sessionlocation);
            $this->db->where($status,0);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('customeraccount');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>".$fromdate . " To : ". $todate. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/debtors_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all debts by date by status session ends


//List expenses by date starts
public function expense_report_by_date(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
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

//Start of saving payment
public function receive_payment(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
        $dueamount=$this->session->userdata('due_details')['due'];
        $amount=$_POST['amount'];
        if($amount>$dueamount){
            $amount=$dueamount;
        }else{
            $amount=$_POST['amount'];
        }
        $invoice=$_POST['invoice'];
        $comment=$_POST['comment'];
        $date=$_POST['date'];
        $cashier= $sessionname;
        $this->db->where('location',$sessionlocation);
        $this->db->where('invoice',$invoice);
        $this->db->where('due',$dueamount);
        $query=$this->db->get('customeraccount');
        $result=$query->result_array();
        $paidamount=$result['0']['amountpaid'];
        $salesamount=($result['0']['salessum']);
        
        $data=array(
                'due'=>$dueamount-$amount,
                'amountpaid'=>($paidamount+$amount)


                
            );
            $this->db->where('location=',$sessionlocation);
            $this->db->where('invoice=',$invoice);
            $this->db->where('due=',$dueamount);
            $this->db->update('customeraccount',$data);

            $receivable=array(
                'date'=>$date,
                'amount'=>$amount,
                'reason'=>"Due Invoice Payment",
                'cashier'=>$cashier,
                'reference'=>$invoice,
                'comment'=>$comment,
                'branch'=>$sessionlocation
                 
                
            );
           $this->db->insert('received_payment',$receivable);
           clearstatcache();
           //$this->load->view('user_panel/dashboard');
           
           
           //$this->load->view('expense_definition/list_expenses');
            redirect('pos/invoicing/list_all_debtors','refresh');
            echo 'New payment received '.'"'.$invoice .'" '.' added!';


    }
}

}