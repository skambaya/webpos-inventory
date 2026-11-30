<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transfer extends CI_Controller {
    public function index(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below        
        //$result=$this->db->get('receipts_summary')->row();
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
           $this->load->view('/transfer_definition/transfer_definition');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

public function transfer_reports(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $this->load->view('transfer_definition/transfer_report');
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
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

            //echo or load your view below
            $this->db->where('location',$sessionlocation);
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $fromdate="Begining ";
            $todate="Now";
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/sales_report_view',$result);
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all sales session ends


    //List transfer by date session starts
        public function transfer_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);

            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //transfer by date session ends


    //List transfer by barcode date session starts
        public function transfer_by_barcode_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);
        $this->db->where('barcode',$barcode);

            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //transfer by barcode date session ends


    //List all transfers session starts
        public function list_all_transfers(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

     
            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all transfers session ends


    //List all transfered stock session starts
        public function list_all_transfered(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

     
            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all transfered session ends


    //List all received stock session starts
        public function list_all_received(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
                //Summation of all fields starts
            $this->db->where('to_branch',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends

     
            $this->db->where('to_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Begining " . " To : ". "End " . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all received session ends

//List transfered by barcode date session starts
        public function transfered_by_barcode_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);
        $this->db->where('barcode',$barcode);

            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //transfered by barcode date session ends

    //List transfered by location date session starts
        public function transfered_by_location_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $location=$_POST['location'];
                //Summation of all fields starts
            $this->db->where('from_branch',$location);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);
        $this->db->where('from_branch',$location);

            $this->db->where('from_branch',$location);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            if($query->num_rows()>0){
                $this->load->view('transfer_definition/transfer_report_view',$result);
            }else{
                echo "No Record found..!";
                $this->load->view('transfer_definition/transfer_report');
            }
            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //transfered by location date session ends

    //List received by barcode date session starts
        public function received_by_barcode_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
            $this->db->where('to_branch',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);
        $this->db->where('barcode',$barcode);

            $this->db->where('to_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //received by barcode date session ends


    //List transfered by date session starts
        public function transfered_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                //Summation of all fields starts
            $this->db->where('from_branch',$sessionlocation);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);

            $this->db->where('from_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Transfered by date session ends


    //List received by date session starts
        public function grn_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                //Summation of all fields starts
            $this->db->where('to_branch',$sessionlocation);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);

            $this->db->where('to_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //received by date session ends

    //List GRN by date session starts
         public function grn_by_barcode_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
            $this->db->where('to_branch',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);

            $this->db->where('to_branch',$sessionlocation);
            $this->db->where('barcode',$barcode);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //GRN by date session ends

    //List GRN by date by location session starts
         public function grn_by_location_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $location=$_POST['location'];
                //Summation of all fields starts
            $this->db->where('to_branch',$location);
            $this->db->where('transfer_date >=',$fromdate);
            $this->db->where('transfer_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
        $this->db->where('transfer_date >=',$fromdate);
        $this->db->where('transfer_date <=',$todate);

            $this->db->where('to_branch',$location);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //GRN by date by location session ends


//List GRN by barcode date session starts
        public function grn_by_barcode_by_qty(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode',"$barcode");
            $this->db->where('invoice',"GRN");
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
            $this->db->where('location',$sessionlocation);
            $this->db->where('invoice',"GRN");
            $this->db->where('barcode',"$barcode");
            $this->db->where('p_date >=',$fromdate);
            $this->db->where('p_date <=',$todate);
            $query=$this->db->get('purchases'); 
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/grn_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //GRN by barcode by date session ends


    //List All GRN session starts
        public function grn_all_received(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
                //Summation of all fields starts
            $this->db->where('to_branch',$sessionlocation);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
        $this->session->set_userdata('fromdate');
            $this->db->where('to_branch',$sessionlocation);
            $query=$this->db->get('stock_transfer');
            $this->db->order_by('transfer_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>"."Start " . " To : ". "  Now" . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('transfer_definition/transfer_report_view',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //All GRN session ends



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


    //List sales by barcode by date session starts
        public function sales_by_barcode_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                //Summation of all fields starts
                $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('barcode =',$barcode);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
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
            $this->db->where('location',$sessionlocation);
            $this->db->where('barcode =',$barcode);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/sales_report_view',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by barcode by date session ends


    //List sales by category by date session starts
        public function sales_by_category_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
                $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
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
            $this->db->where('location',$sessionlocation);
                $this->db->where('category =',$category);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $dates=($category. "  Category: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/sales_report_view',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by category by date session ends


//List expenses by date starts
public function sales_report_by_date(){
//Checking session
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
         $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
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

//Start of Finding store
public function find_store(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //print($sessionlocation=$this->session->userdata('slocation'));
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('id');
           $query= $this->db->get('stock_transfer_summary');
           $result=$query->result_array();
           $prev_transfer_no=($result['0']['id']);
           if(null==!$prev_transfer_no){$curr_transfer_no=$prev_transfer_no+1;  
           }else{
            $curr_transfer_no=1;
           }                    
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $branch_name=$_POST['location'];
        //echo $fullname;
        $this->db->where('branch_name =',$branch_name);
        $this->db->where('branch_name !=',$sessionlocation);
        //$this->db->where('password',$password);
        $query=$this->db->get('branches');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if store is found, update existing data
            $to_branch=$result['0']['branch_name'];
            $this->session->set_userdata('branch_id',$result['0']['branch_id']);
            $this->session->set_userdata('to_branch',$result['0']['branch_name']);
            $this->session->set_userdata('branch_address',$result['0']['branch_location']);
            $this->session->set_userdata('branch_telephone',$result['0']['branch_telephone']);

            $branch_id=$this->session->userdata('branch_id');
            $branch_name=$this->session->userdata('branch_name');
            $branch_address=$this->session->userdata('branch_location');
            $branch_telephone=$this->session->userdata('branch_telephone');
            $this->session->set_userdata('prev_transfer',$prev_transfer_no); 
            $this->load->view('/transfer_definition/transfer_definition_branch');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select branch first to proceed...!";
        $this->session->set_userdata('success',$success);
            redirect('/transfer_stock/transfer', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }        

    //End of Find store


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
           }else{$prev_sale_no=001;}                
           //Invoice number manipulation
            $this->db->select_max('invoice');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_inv_no=($result['0']['invoice']);
           if(null==!$prev_inv_no){
            $curr_inv_no=$prev_inv_no+1;
            $this->session->set_userdata('curr_inv_no',$curr_inv_no);
        }
        else{$prev_inv_no=001;}
                 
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

    //Start of Saving transfer

public function save_transfer(){
    if(null==$this->session->userdata('branch_id') Or null==$this->session->userdata('to_branch') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process branch details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('transfer_definition/transfer_definition');
}
else{
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        $branch_id=$this->session->userdata('branch_id');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('id');
           $query= $this->db->get('stock_transfer_summary');
           $result=$query->result_array();
           $prev_transfer_no=($result['0']['id']);
           if(null==!$prev_transfer_no){$curr_transfer_no=$prev_transfer_no+1;  
           }else{
            $prev_transfer_no=0;
            $curr_transfer_no=$prev_transfer_no+1;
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
$branch_id=$this->session->userdata('branch_id');
$branch_name=$this->session->userdata('to_branch');
$branch_location=$this->session->userdata('branch_location');
$transfer_id=$curr_transfer_no;
$transfer_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$this->session->set_userdata('stamp',$stamp);
$this->session->set_userdata('to_branch',$branch_name);
$invoice=$_POST['invoice'];
$uom=$_POST['txtUom'];
$batch=$_POST['txtBatch'];
$pcs=$_POST['txtPcs'];
$expiry=$_POST['txtExpiry'];

            foreach ($Barcode as $key => $value) {
                //stock for the source branch
                $itembarcode=$value;
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('uom',$uom[$key]);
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
                
                //Updating stock of the source branch
                $this->db->set('stock',$updated_stock);
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('uom',$uom[$key]);
                $this->db->update('products');
                //print_r($updated_stock);
                
                //Log for the source branch
                $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>$soldqty,
                'comment'=>"Transfered to other store",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$transfer_date,
                'location'=>$sessionlocation     
                );
                $this->db->insert('product_log',$logdata);
                 
                //Updating stock of the destination branch 
                $itembarcode=$value;
                $this->db->where('location',$branch_name);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('uom',$uom[$key]);
                $stock=$this->db->get('products');                
                $curr_stock=$stock->result_array();
                if($stock->num_rows()>0){
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock+$soldqty;
                $this->db->set('stock',$updated_stock);
                $this->db->where('location',$branch_name);
                $this->db->where('barcode',$itembarcode);
                $this->db->where('uom',$uom[$key]);
                $this->db->update('products');

                //Log for the destination branch
                $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>$soldqty,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Received from other store",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$transfer_date,
                'location'=>$branch_name     
                );
                $this->db->insert('product_log',$logdata);
                }
                else
                {//add new product to to_branch
                 $newdata=array(
                'productname'=>$Productname[$key],
'barcode'=>$Barcode[$key],
'description'=>$Productname[$key],
'category'=>$Category[$key],
'tax'=>$Tax[$key],
'stock'=>$soldqty,
'selling_price'=>$Selling_price[$key],
'buying_price'=>$Buying_price[$key],
'expiry'=>$transfer_date,
'image'=>$Productname[$key],
'status'=>1,
'location'=>$branch_name,
'uom'=>$uom[$key],
'pcs'=>$pcs[$key],
'batch'=>$batch[$key],
'expiry'=>$expiry[$key]
            );
            $this->db->insert('products',$newdata);
                            }
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$soldqty,
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'branch_id'=>$branch_id,
                'to_branch'=>$branch_name,
                'transfer_id'=>$transfer_id,
                'transfer_date'=>$transfer_date,
                'cashier'=>$Cashier,
                'stamp'=>$stamp,
                'from_branch'=>$sessionlocation,
                'uom'=>$uom[$key],
                'pcs'=>$pcs[$key],
                'batch'=>$batch[$key],
                'expiry'=>$expiry[$key]
                
            );


           $this->db->insert('stock_transfer',$data);


}

$branch_id=$this->session->userdata('branch_id');
$branch_name=$this->session->userdata('to_branch');
$branch_location=$this->session->userdata('branch_location');
$transfersummarydata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'branch_id'=>$branch_id,
         'to_branch'=>$branch_name,
         'transfer_date'=>$transfer_date,
         'amount'=>$carttotal,
         'stamp'=>$stamp,
         'cashier'=>$sessionname,
         'from_branch'=>$sessionlocation
);

        $this->db->insert('stock_transfer_summary',$transfersummarydata);
       $this->session->unset_userdata('branch_id');
            //$this->session->unset_userdata('to_branch');
            //$this->session->unset_userdata('vrn');
            //$this->session->unset_userdata('branch_location');
            //$this->session->unset_userdata('branch_telephone');
            //$this->session->unset_userdata('status');
        $success="Transfer success!";
        redirect('transfer_stock/transfer/find_transfer_note');
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('transfer_stock/transfer/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
            //$this->session->unset_userdata('branch_id');
            //$this->session->unset_userdata('to_branch');
            //$this->session->unset_userdata('vrn');
            //$this->session->unset_userdata('branch_location');
            //$this->session->unset_userdata('branch_telephone');
           //$this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving transfer



 //Start of Saving sales invoice

public function save_sales_invoiceold(){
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
$Buyer_address=$this->session->userdata('address');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;
$carttotal=$_POST['carttotal'];
$stamp=$_POST['datestamp'];
$amountpaid=$_POST['amountpaid'];
$this->session->set_userdata('stamp',$stamp);
$invoice=$this->session->userdata('prev_inv_no')+1;

            foreach ($Barcode as $key => $value) {
    if($Tax[$key]=='3' Or $Tax[$key]=='5'){
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('barcode',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock-$Quantity[$key];
                $this->db->set('stock',$updated_stock);
                $this->db->where('barcode',$itembarcode);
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
                'location'=>$sessionlocation
                
            );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}else{
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('barcode',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock-$Quantity[$key];
                $this->db->set('stock',$updated_stock);
                $this->db->where('barcode',$itembarcode);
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
           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}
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
        $this->db->insert('receipts_summary',$buyerdata);
        $this->db->insert('customeraccount',$customeraccountdata);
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


//Fetching the current transfer note
 public function find_transfer_note(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');
        $to_branch=$this->session->userdata('to_branch');
        $branch_id=$this->session->userdata('branch_id');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->select_sum('amount'); 
            $this->db->from('stock_transfer');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->order_by('transfer_id','ASC');
            $query=$this->db->get('stock_transfer');
            $result['transferlist']=$query->result_array(); 
            //$this->session->set_userdata('to_branch',$branch_name);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->session->set_userdata('transfer_id',$result['transferlist']['0']['transfer_id']);
            $this->session->set_userdata('branch_id',$result['transferlist']['0']['branch_id']);
            $this->session->set_userdata('transfer_date',$result['transferlist']['0']['transfer_date']);
            $this->load->view('transfer_definition/transfer_note_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current transfer


    //Fetching the current transfer note for printing
 public function find_transfer_note_for_print(){
        $this->load->model('UserCheck');
        $this->UserCheck->getCompany();
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $stamp=$this->session->userdata('stamp');
        $sessionlocation=$this->session->userdata('slocation');
        $to_branch=$this->session->userdata('to_branch');
        $branch_id=$this->session->userdata('branch_id');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->select_sum('quantity'); 
            $this->db->from('stock_transfer');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            
            
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->select_sum('amount'); 
            $this->db->from('stock_transfer');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            

            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
             
            $this->db->where('stamp=',$stamp);
            $this->db->where('to_branch=',$to_branch);
            $this->db->order_by('transfer_id','ASC');
            $query=$this->db->get('stock_transfer');
            $result['transferlist']=$query->result_array(); 
            //$this->session->set_userdata('to_branch',$branch_name);
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->session->set_userdata('transfer_id',$result['transferlist']['0']['transfer_id']);
            $this->session->set_userdata('branch_id',$result['transferlist']['0']['branch_id']);
            $this->session->set_userdata('transfer_date',$result['transferlist']['0']['transfer_date']);
            $this->load->view('transfer_definition/transfer_note_print',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current transfer note for printing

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
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/invoice_preview',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

//End of fetching the current Invoice for previewing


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
            $dates="";            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/receipt_print',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    
    }
    //End of receipt printing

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
