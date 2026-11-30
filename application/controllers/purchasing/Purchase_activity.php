<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_activity extends CI_Controller {
    public function index(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           if(null==!$prev_purchase_no){
            $curr_purchase_no=$prev_purchase_no+1;
           }else{$curr_purchase_no=001;}
 
//checking the existence of the user first
//if customer is found, update existing data
$this->session->set_userdata('tin','999999999');
$this->session->set_userdata('name','SUNDRY CREDITOR');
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
            $this->session->set_userdata('prev_inv',$prev_purchase_no);
            $this->load->view('purchases_definition/purchase_supplier');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//Invoice payment starts
public function inv_pay($invoice_no=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        //$this->db->where('location',$sessionlocation);
        $this->db->where('invoice',$invoice_no);
        $query=$this->db->get('supplieraccount');
        $result=$query->result_array();
        $this->session->set_userdata('due_details',$result['0']);



            //echo or load your view below
            $msg= "Trans. number:" . $invoice_no;
            $this->session->set_userdata('msg',$msg);
            $this->session->set_userdata('invoice',$invoice_no);
            //$this->db->where('location',$sessionlocation);
            $this->db->where('invoice',$invoice_no);
            $query=$this->db->get('purchases');
            $result['saleslist']=$query->result_array();
            $this->load->view('purchases_definition/credit_payment',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


//Invoice payment  ends



//Start of saving payment
public function inv_payment(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
        $invoice=$_POST['invoice'];
        $amount=$_POST['amount'];
        $dueamount=$this->session->userdata('due_details')['due'];
        if($amount>$dueamount){            
          $amount=$this->session->userdata('due_details')['due'];
      }else{
        $amount=$_POST['amount'];
      }
        $comment=$_POST['comment'];
        $date=$_POST['date'];
        $cashier= $sessionname;        
        //$this->db->where('location',$sessionlocation);
        $this->db->where('invoice',$invoice);
        $this->db->where('due',$dueamount);
        $query=$this->db->get('supplieraccount');
        $result=$query->result_array();
        $paidamount=$result['0']['amountpaid'];
        $p_total=($result['0']['p_total']);
        
        $data=array(
                'due'=>$dueamount-$amount,
                'amountpaid'=>($paidamount+$amount)


                
            );
            //$this->db->where('location=',$sessionlocation);
            $this->db->where('invoice=',$invoice);
            $this->db->where('due=',$dueamount);
            $this->db->update('supplieraccount',$data);

            $payable=array(
                'date'=>$date,
                'amount'=>$amount,
                'reason'=>"Credit Invoice Payment",
                'cashier'=>$cashier,
                'reference'=>$invoice,
                'comment'=>$comment,
                'branch'=>$sessionlocation
                 
                
            );
        $pldata=array(
         'trdate'=>$date,
         'cr'=>"",
         'dr'=>$amount,
         'particulars'=>"Credit Invoice Payment - ".$comment,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
           $this->db->insert('paid_invoices',$payable);
           $this->db->insert('pl',$pldata);
           //clearstatcache();
           //$this->load->view('user_panel/dashboard');
           
           
           //$this->load->view('expense_definition/list_expenses');
            redirect('purchasing/Purchase_activity/list_all_creditors','refresh');
            echo 'New payment done '.'"'.$invoice .'" '.' added!';


    }
}


//End of saving payment


//Credit invoice view starts

public function credit_view($invoice_no=''){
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
            $this->db->where('invoice',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
           $this->db->where('invoice',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('invoice',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('purchases');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('invoice',$invoice_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('invoice','ASC');
            $query=$this->db->get('purchases');
            $result['saleslist']=$query->result_array();
            if($query->num_rows()>0){
             $this->session->set_userdata('s_name',$result['saleslist']['0']['s_name']); 
            $this->session->set_userdata('s_address',$result['saleslist']['0']['s_address']); 
            $this->session->set_userdata('s_tin',$result['saleslist']['0']['s_tin']); 
            $this->session->set_userdata('s_vrn',$result['saleslist']['0']['s_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('curr_inv_no',$result['saleslist']['0']['invoice']);
            $this->session->set_userdata('sale_date',$result['saleslist']['0']['p_date']); 
            $this->session->set_userdata('paytype',$result['saleslist']['0']['paytype']); 
            $this->session->set_userdata('sale_id',$result['saleslist']['0']['p_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('collected_by',$result['saleslist']['0']['collected_by']);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            
            $this->load->view('purchases_definition/credit_invoice_preview',$result);
            }else
            {
                echo "Invoice details not found!";
                $this->load->view('billing/creditorsreport');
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
//Credit invoice view ends

//start of purchase order creation
public function purchase_order(){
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
            $this->load->view('purchases_definition/lpo_definition');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }
}
//End of purchase order creation
//Goods receive Dashboard
public function goods_receive(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below        
        //$result=$this->db->get('receipts_summary')->row();
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           $curr_purchase_no=$prev_purchase_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
            $this->load->view('purchases_definition/receive_goods');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}





//purchase report dashboard

public function purchases_reports(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
          if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('purchases_definition/purchasesreport_elevated');
            }else{$this->load->view('purchases_definition/purchasesreport');
        }
            //echo or load your view below        
        //$result=$this->db->get('receipts_summary')->row();
            //Sale  id manipulation
            //$this->db->select_max('p_id');
           //$query= $this->db->get('purchase_summary');
           //$result=$query->result_array();
           //$prev_purchase_no=($result['0']['p_id']);
           //$curr_purchase_no=$prev_purchase_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//purchase report dashboard

public function sales_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            echo 'Sales reports';
            $this->load->view('billing/salesreport');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


    //List All Purchases session starts
        public function list_all_purchases(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');

        echo "Location: ". "All locations";

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('purchases');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

            //echo or load your view below
            //$this->db->where('location',$sessionlocation);
            $query=$this->db->get('purchases');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/purchases_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all purchases session ends


    //List All credits session starts
        public function list_all_creditors(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //echo or load your view below
            
            $this->db->where('invoice<>',"GRN");
            $this->db->select_sum('p_total'); 
            $this->db->from('supplieraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['p_total']);

             
             $this->db->where('invoice<>',"GRN");
             $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('invoice<>',"GRN");
             $this->db->select_sum('due');
            $this->db->from('supplieraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);         



            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $query=$this->db->get('supplieraccount');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/creditors_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all credits session ends


    //List creditors by date session starts
        public function creditors_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $debtlocation=$_POST['location'];
                //Summation of all fields starts
            $this->db->where('location',$debtlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('p_total'); 
            $this->db->from('supplieraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['p_total']);
            
            $this->db->where('location',$debtlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('location',$debtlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('due');
            $this->db->from('supplieraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);

            $this->db->where('location',$debtlocation);
            $this->db->where('invoice<>',"GRN");
            $query=$this->db->get('supplieraccount');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/creditors_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //creditors by date session ends


    //List all creditors per my location starts
        public function creditors_my_location(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        $role=$this->session->userdata('role');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('amountpaid',0);
            $this->db->where('invoice<>',"GRN");
            $this->db->select_sum('p_total'); 
            $this->db->from('supplieraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['p_total']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('amountpaid',0);
            $this->db->where('invoice<>',"GRN");
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('amountpaid',0);
            $this->db->where('invoice<>',"GRN");
            $this->db->select_sum('due');
            $this->db->from('supplieraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

            $this->db->where('location',$sessionlocation);
            $this->db->where('amountpaid',0);
            $this->db->where('invoice<>',"GRN");
            $query=$this->db->get('supplieraccount');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."All ". "  supplier ". " dues from ".$sessionlocation. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/creditors_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//List all creditors per my location ends



    //List creditors by date by supplier session starts
        public function creditors_by_date_by_supplier(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $s_name=$_POST['s_name'];
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->like('s_name',$s_name);
            $this->db->or_where('s_tin',$s_name);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('p_total'); 
            $this->db->from('supplieraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['p_total']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->like('s_name',$s_name);
            $this->db->or_where('s_tin',$s_name);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->like('s_name',$s_name);
            $this->db->or_where('s_tin',$s_name);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('due');
            $this->db->from('supplieraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);

            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->like('s_name',$s_name);
            $this->db->or_where('s_tin',$s_name);
            $query=$this->db->get('supplieraccount');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/creditors_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //creditors by date by supplier session ends


    //List creditors by date by status session starts
        public function creditors_by_date_by_status(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $status=$_POST['status'];
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where($status,0);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('p_total'); 
            $this->db->from('supplieraccount');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('p_total',$unitssold[0]['p_total']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where($status,0);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$ttl[0]['amountpaid']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where($status,0);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('due');
            $this->db->from('supplieraccount');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('due',$ttlvat[0]['due']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);

            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice<>',"GRN");
            $this->db->where($status,0);
            $query=$this->db->get('supplieraccount');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/creditors_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //creditors by date by status session ends




    //List purchases by date session starts
        public function purchases_by_date(){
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
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('purchases');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);

            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('purchases');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/purchases_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by date session ends


    //List purchases by barcode by date session starts
        public function purchases_by_barcode_by_date(){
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
                $barcode=$_POST['barcode'];
                //Summation of all fields starts

            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('purchases');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);
        $this->db->where('barcode',$barcode);

            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('purchases');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/purchases_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by barcode by date session ends


   //List purchases by barcode by date session starts
        public function purchases_by_category_by_date(){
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
                $category=$_POST['category'];
                //Summation of all fields starts

            $this->db->where('location',$sessionlocation);
            $this->db->where('category',$category);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('category',$category);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('category',$category);
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('vat_amount');
            $this->db->from('purchases');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('p_date >=',$fromdate);
        $this->db->where('p_date <=',$todate);
        $this->db->where('category',$category);

            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('purchases');
            $this->db->order_by('p_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/purchases_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by barcode by date session ends


//List expenses by date starts
public function sales_report_by_date(){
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

//Start of loading frame
    //public function loadframe(){
        //$this->load->view('billing/embed_search');
  //echo "Frame Loaded";
    //}

    //Start of Finding supplier for purchases
    public function find_supplier(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           if(null==!$prev_purchase_no){
            $curr_purchase_no=$prev_purchase_no+1;
           }else{$curr_purchase_no=001;}
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('supplier');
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
            $this->session->set_userdata('prev_inv',$prev_purchase_no);
            $this->load->view('purchases_definition/purchase_supplier');

        }
        else{
            //supplier not found  
            $notfound="Select supplier..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select supplier first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('purchasing/purchase_activity', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find supplier for purchases




        //Start of Finding supplier for lpo
    public function find_supplier_lpo(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('po_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['p_id']);
           if(null==!$prev_inv_no){
            $curr_inv_no=$prev_inv_no+1;
           }else{$curr_inv_no=001;}
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('supplier');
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
            $this->load->view('purchases_definition/lpo_definition_supplier');

        }
        else{
            //supplier not found  
            $notfound="Select supplier..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select supplier first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('purchasing/purchase_activity/purchase_order', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find supplier for lpo

//Start of Saving lpo

public function save_lpo(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('purchases_definition/lpo_definition');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('p_id');
           $query= $this->db->get('po_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['p_id']);
          if(null==$prev_inv_no){
            $prev_inv_no=00;
            $curr_inv_no=001;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
          }else{$curr_inv_no=$prev_inv_no+1;
          $this->session->set_userdata('curr_inv_no',$curr_inv_no);
      }          

            //echo or load your view below
            $this->load->helper('date');
$lpo=$curr_inv_no;
//$invoice=$_POST['txtInvoice'];
//$paid=$_POST['txtPaid'];
//$comment=$_POST['txtComment'];
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$p_id=$curr_inv_no;
$p_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$amountpaid=$_POST['amountpaid'];
//$collected=$_POST['collected'];
$stamp=$_POST['datestamp'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$curr_inv_no;

            foreach ($Barcode as $key => $value) {

                //print_r($updated_stock);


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
                's_tin'=>$s_tin,
                's_vrn'=>$s_vrn,
                's_name'=>$s_name,
                's_address'=>$s_address,
                'net_amount'=>$Amount[$key],
                'p_id'=>$p_id,
                'p_date'=>$p_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>$lpo,
                'location'=>$sessionlocation,
                'stamp'=>$stamp
                
            );
           $this->db->insert('po',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}

$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$supplierdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         's_tin'=>$s_tin,
         's_vrn'=>$s_vrn,
         's_name'=>$s_name,
         's_address'=>$s_address,
         'p_date'=>$p_date,
         'p_total'=>$carttotal,
         'invoice'=>$curr_inv_no,
         //'paytype'=>$paid,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'cashier'=>$sessionname,
         'location'=>$sessionlocation,
         'stamp'=>$stamp
);

        $this->db->insert('po_summary',$supplierdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        redirect('purchasing/Purchase_activity/find_lpo_for_previewing');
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
//End of saving lpo

//Fetching the current lpo for previewing
 public function find_lpo_for_printing(){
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
            $this->db->from('po');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('po');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('po');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('p_id','ASC');
            $query=$this->db->get('po');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('s_name',$result['saleslist']['0']['s_name']); 
            $this->session->set_userdata('s_address',$result['saleslist']['0']['s_address']); 
            $this->session->set_userdata('s_tin',$result['saleslist']['0']['s_tin']); 
            $this->session->set_userdata('s_vrn',$result['saleslist']['0']['s_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('p_date',$result['saleslist']['0']['p_date']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('p_id',$result['saleslist']['0']['p_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PURCHASE ORDER");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/po_printing',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current lpo for previewing


    //Fetching the current lpo for previewing
 public function find_lpo_for_previewing(){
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
            $this->db->from('po');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('po');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('po');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('p_id','ASC');
            $query=$this->db->get('po');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('s_name',$result['saleslist']['0']['s_name']); 
            $this->session->set_userdata('s_address',$result['saleslist']['0']['s_address']); 
            $this->session->set_userdata('s_tin',$result['saleslist']['0']['s_tin']); 
            $this->session->set_userdata('s_vrn',$result['saleslist']['0']['s_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('p_date',$result['saleslist']['0']['p_date']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('p_id',$result['saleslist']['0']['p_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PURCHASE ORDER");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/po_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current lpo for previewing

        //Start of Finding supplier name for purchases

    public function find_supplier_name(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           if(null==!$prev_purchase_no){
            $curr_purchase_no=$prev_purchase_no+1;
           }else{$curr_purchase_no=001;}
        $cus_name=$_POST['cus_name'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->like('name',$cus_name);
        //$this->db->where('password',$password);
        $query=$this->db->get('supplier');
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
            $this->session->set_userdata('prev_inv',$prev_purchase_no);
            $this->load->view('purchases_definition/purchase_supplier');

        }
        else{
            //supplier not found  
            $notfound="Select supplier..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select supplier first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('purchasing/purchase_activity', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find supplier name for purchases


        //Start of Finding supplier for receive
    public function find_supplier_receive_stock(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           if(null==!$prev_purchase_no){
            $curr_purchase_no=$prev_purchase_no+1;
           }else{$curr_purchase_no=001;}
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->where('tin',$tin);
        //$this->db->where('password',$password);
        $query=$this->db->get('supplier');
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
            $this->session->set_userdata('prev_inv',$prev_purchase_no);
            $this->load->view('purchases_definition/receive_goods_from');

        }
        else{
            //supplier not found  
            $notfound="Select supplier..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select supplier first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('purchasing/purchase_activity/goods_receive', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find supplier for receive stock

//Start of listing Lpos
 public function list_lpo(){
    echo "Lpo List";
            $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){

            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('po_summary');
            //$this->db->order_by('p_id','DESC');
            $this->db->order_by('p_date','DESC');
            $result['saleslist']=$query->result_array();            
            $this->load->view('purchases_definition/lpo_report_view',$result);
 }
}

//Start of viewing Lpo
public function lpo_view($lpo_no=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
             $this->db->where('p_id=',$lpo_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('po');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('p_id=',$lpo_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('po');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            $this->db->where('p_id=',$lpo_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('po');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('p_id=',$lpo_no);
            $this->db->where('location=',$sessionlocation);
            $this->db->order_by('p_id','ASC');
            $query=$this->db->get('po');
            $result['saleslist']=$query->result_array();  
            $this->session->set_userdata('s_name',$result['saleslist']['0']['s_name']); 
            $this->session->set_userdata('s_address',$result['saleslist']['0']['s_address']); 
            $this->session->set_userdata('s_tin',$result['saleslist']['0']['s_tin']); 
            $this->session->set_userdata('s_vrn',$result['saleslist']['0']['s_vrn']);       
            $this->session->set_userdata('lpo',$result['saleslist']['0']['lpo']); 
            $this->session->set_userdata('p_date',$result['saleslist']['0']['p_date']); 
            $this->session->set_userdata('stamp',$result['saleslist']['0']['stamp']);
            $this->session->set_userdata('p_id',$result['saleslist']['0']['p_id']);
            $this->session->set_userdata('cashier',$result['saleslist']['0']['cashier']);
            $this->session->set_userdata('title',"PURCHASE ORDER");
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('purchases_definition/po_printing',$result);

        }
    }
//End of Viewing LPO

//End of list Lpos

         //Start of Finding supplier name for receive
    public function find_supplier_name_receive_stock(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           if(null==!$prev_purchase_no){
            $curr_purchase_no=$prev_purchase_no+1;
           }else{$curr_purchase_no=001;}
        $cus_name=$_POST['cus_name'];
        //echo $fullname;
        $this->db->where('status',"1");
        $this->db->like('name',$cus_name);
        //$this->db->where('password',$password);
        $query=$this->db->get('supplier');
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
            $this->session->set_userdata('prev_inv',$prev_purchase_no);
            $this->load->view('purchases_definition/receive_goods_from');

        }
        else{
            //supplier not found  
            $notfound="Select supplier..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select supplier first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('purchasing/purchase_activity/goods_receive', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find supplier name for receive stock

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

   //Start of Saving purchases

public function save_purchases(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process supplier details missing!";
        $this->session->set_userdata('success',$success);
    echo $success;
    //exit();
    $this->load->view('Purchases_definition/purchase_entry');
}
else{
    $sessionname=$this->session->userdata('sname');
    $sessionid=$this->session->userdata('sid');
    $custom_menu=$this->session->userdata('smenu');
    $sessionlocation=$this->session->userdata('slocation');
    if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           $curr_purchase_no=$prev_purchase_no+1;
            //echo or load your view below
            $this->load->helper('date');
$lpo=$_POST['txtLpo'];
$p_id=$curr_purchase_no;
$invoice=$_POST['txtInvoice'];
$paid=$_POST['txtPaid'];
$comment=$_POST['txtComment'];
$truck=$_POST['txtTruck'];
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$expiry=$_POST['txtExpiry'];
$batch=$_POST['txtBatch'];
$Category=$_POST['txtCategory'];
$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$p_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$amountpaid=$_POST['amountpaid'];
$collected=$_POST['collected'];


$due=$carttotal;
switch ($paid) {
    case 'paid':
    $due=0.00;
    $amountpaid=$carttotal;
        break;
    
    default:
       $due=($carttotal-$amountpaid);
       $amountpaid=$amountpaid;
        break;
}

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
                $updated_stock=$itemstock+$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->set('Selling_price',$Selling_price[$key]);
                $this->db->set('buying_price',$Buying_price[$key]);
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
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>$vat_amount,
                'expiry'=>$expiry[$key],
                'category'=>$Category[$key],
                's_tin'=>$s_tin,
                's_vrn'=>$s_vrn,
                's_name'=>$s_name,
                's_address'=>$s_address,
                'net_amount'=>$Amount[$key],
                'p_id'=>$p_id,
                'p_date'=>$p_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>$lpo,
                'invoice'=>$invoice,
                'batch'=>$batch[$key],
                'paytype'=>$paid,
                'comment'=>$comment,
                'truck'=>$truck,
                'location'=>$sessionlocation,
                'collected_by'=>$collected
                
            );

$logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>$Quantity[$key],
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Purchases",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$p_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('purchases',$data);
           $this->db->insert('purchase_summary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}

$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$supplierdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         's_tin'=>$s_tin,
         's_vrn'=>$s_vrn,
         's_name'=>$s_name,
         's_address'=>$s_address,
         'p_date'=>$p_date,
         'p_total'=>$carttotal,
         'invoice'=>$invoice,
         'paytype'=>$paid,
         'amountpaid'=>$amountpaid,
         'due'=>$due,
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('supplieraccount',$supplierdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('/purchasing/purchase_activity/', 'refresh');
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
//End of saving purchases

public function creditors_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $this->load->view('purchases_definition/creditorsreport');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


//Start of Saving received

public function save_received(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process supplier details missing!";
        $this->session->set_userdata('success',$success);
    echo $success;
    //exit();
    $this->load->view('purchases_definition/purchase_entry');
}
else{
    $sessionname=$this->session->userdata('sname');
    $sessionid=$this->session->userdata('sid');
    $custom_menu=$this->session->userdata('smenu');
    $sessionlocation=$this->session->userdata('slocation');
    if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('p_id');
           $query= $this->db->get('purchase_summary');
           $result=$query->result_array();
           $prev_purchase_no=($result['0']['p_id']);
           $curr_purchase_no=$prev_purchase_no+1;
            //echo or load your view below
            $this->load->helper('date');
$lpo=$_POST['txtLpo'];
$invoice=$_POST['txtInvoice'];
$paid=$_POST['txtPaid'];
$comment=$_POST['txtComment'];
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$p_id=$curr_purchase_no;
$p_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$amountpaid=$_POST['amountpaid'];

            foreach ($Barcode as $key => $value) {
    if($Tax[$key]=='3' Or $Tax[$key]=='5'){
                //Updating stock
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
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                's_tin'=>$s_tin,
                's_vrn'=>$s_vrn,
                's_name'=>$s_name,
                's_address'=>$s_address,
                'net_amount'=>$Amount[$key],
                'p_id'=>$p_id,
                'p_date'=>$p_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>$lpo,
                'invoice'=>$invoice,
                'paytype'=>$paid,
                'comment'=>$comment,
                'location'=>$sessionlocation
                
            );

   $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>$Quantity[$key],
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Received from external",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$p_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('purchases',$data);
           $this->db->insert('purchase_summary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}else{
                //Updating stock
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
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                's_tin'=>$s_tin,
                's_vrn'=>$s_vrn,
                's_name'=>$s_name,
                's_address'=>$s_address,
                'net_amount'=>($Amount[$key]/1.18),
                'p_id'=>$p_id,
                'p_date'=>$p_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"$lpo",
                'invoice'=>$invoice,
                'paytype'=>$paid,
                'comment'=>$comment,
                'location'=>$sessionlocation
                
            );
      $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>$Quantity[$key],
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Received from external",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$sale_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('purchases',$data);
           $this->db->insert('purchase_summary',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}
}

$s_tin=$this->session->userdata('tin');
$s_vrn=$this->session->userdata('vrn');
$s_name=$this->session->userdata('name');
$s_address=$this->session->userdata('address');
$supplierdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         's_tin'=>$s_tin,
         's_vrn'=>$s_vrn,
         's_name'=>$s_name,
         's_address'=>$s_address,
         'p_date'=>$p_date,
         'p_total'=>$carttotal,
         'invoice'=>$invoice,
         'paytype'=>$paid,
         'amountpaid'=>$amountpaid,
         'due'=>($carttotal-$amountpaid),
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        $this->db->insert('supplieraccount',$supplierdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('/purchasing/purchase_activity/goods_receive/', 'refresh');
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
//End of saving received

}
