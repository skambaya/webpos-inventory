<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends CI_Controller {
    public function index(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('location');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //echo 'Expenses';
            $query=$this->db->get('settings');
            $result['settingslist']=$query->result_array();
            echo $sessionlocation;
            $this->load->view('setting_definition/settings_definition',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

public function locations(){
        //echo 'Expenses';
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $this->load->view('setting_definition/locations_definition');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


public function company_setting(){
        //echo 'Expenses';
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
           $query=$this->db->get('company');
            $result['settingslist']=$query->result_array();
            $this->load->view('setting_definition/company_definition',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//List expenses by date starts
public function expense_report_by_date(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
        $this->db->where('date >=',$fromdate);
        $this->db->where('date <=',$todate);
        $this->db->where('location =',$sessionlocation);
            $query=$this->db->get('expenses');
            $this->db->order_by('date','ASC');
            $result['expenselist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('expense_definition/list_expenses',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses by date


    //List expenses all starts
public function expenses_all(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $this->db->where('location =',$sessionlocation);
            $query=$this->db->get('expenses');
            $this->db->order_by('date','ASC');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_expenses',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses all

    //Start of location deleting

    public function delete_location($location_id=''){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        $role=$this->session->userdata('role');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
        $this->db->where('id',$location_id);
        $query=$this->db->get('branches');
        $result=$query->result_array();
        //checking the existence of the user first
        if($query->num_rows()>0){
            //if user is found
        $this->db->where('id',$location_id);
        $this->db->delete('branches');

         $query=$this->db->get('branches');
            $result['locationlist']=$query->result_array();
             $this->load->view('setting_definition/list_locations',$result);
            print_r("Location deleted!");
            $location_id="xx";


        }else{print_r("Not found locationfor deletion!");}
        }
        }

        //End of location deleting

//Start of saving locations
    public function save_location(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    echo $id;
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        //$details=$_POST['details'];
        $locationname=$_POST['locationname'];
        $locationaddress=$_POST['locationaddress'];
        $locationcode=$_POST['locationcode'];
        $locationstatus=$_POST['locationstatus'];
        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        $this->db->where('branch_id',$locationcode);
        $query=$this->db->get('branches');
        $result=$query->result_array();
        if($query->num_rows()>0){
              if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        $data=array(
                'branch_name'=>$locationname,
                'branch_location'=>$locationaddress,
                'branch_id'=>$locationcode,
                'status'=>$locationstatus
                
            );
            $this->db->where('branch_id',$locationcode);
            $this->db->update('branches',$data);
            $success="Location saved successfully";
            $this->session->set_userdata('success',$success);
            redirect('setting/Setting/locations/', 'refresh');
 

            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('setting_definition/locations_definition');
        }



        }

        else{
             
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        $data=array(
                'branch_name'=>$locationname,
                'branch_location'=>$locationaddress,
                'branch_id'=>$locationcode,
                'status'=>$locationstatus
                
            );
            $this->db->insert('branches',$data);
            $success="Location saved successfully";
            $this->session->set_userdata('success',$success);
            redirect('setting/Setting/locations/','refresh');
            //redirect(base_url(),'refresh');           

 }else{
     $this->load->view('setting_definition/locations_definition');
        }
 }
}
//end of saving locations

//start of saving settings
public function save_settings(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    echo $id;
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        //$details=$_POST['details'];
        $tillno=$_POST['tillno'];
        $stocklimit=$_POST['stocklimit'];
        $stockallert=$_POST['stockallert'];
        $printertype=$_POST['ptintertype'];

        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        $data=array(
                'stock_limit'=>$stocklimit,
                'printer_type'=>$printertype,
                'till_no'=>$tillno,
                'allert_value'=>$stockallert

                
            );
            $this->db->update('settings',$data);
            $success="Settings saved successfully";
            $this->session->set_userdata('success',$success);
            redirect('setting/Setting/', 'refresh');
            
        
            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('setting_definition/settings_definition');
        }
 }

//end of saving settigs



//start of saving company
public function save_company(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    echo $id;
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        $user_city=$this->session->userdata('user_city');
        //$details=$_POST['details'];
        $company_name=$_POST['company_name'];
        $company_tin=$_POST['company_tin'];
        $company_vrn=$_POST['company_vrn'];
        $company_address=$_POST['company_address'];
        $company_telephone=$_POST['company_telephone'];
        $company_city=$_POST['company_city'];
        $company_box=$_POST['company_box'];
        $company_bank=$_POST['company_bank'];
        $company_footer=$_POST['company_footer'];
        $bearer=$_POST['bearer'];
        $active_business=$_POST['active_business'];
        $vfd_api_url=$_POST['vfd_api_url'];

  

        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
        

        $data=array(
                'company'=>$company_name,
                'tin'=>$company_tin,
                'vrn'=>$company_vrn,
                'city'=>$company_city,
                'box'=>$company_box,
                'address'=>$company_address,
                'telephone'=>$company_telephone,
                'bank_details'=>$company_bank,
                'footer_note'=>$company_footer,
                'bearer'=>$bearer,
                'active_business'=>$active_business,
                'vfd_api_url'=>$vfd_api_url

                

                
            );
            $this->db->where('city',$company_city);
            $query=$this->db->get('company');
            if($query->num_rows()>0){
             $this->db->where('city',$company_city);
            $this->db->update('company',$data);
            $success="This Branch's settings Updated successfully ";
            $this->session->set_userdata('success',$success);
            redirect('setting/Setting/company_setting', 'refresh');  
            }else{
            $this->db->insert('company',$data);
            $success=" New Branch Settings saved successfully  ";
            $this->session->set_userdata('success',$success);
            redirect('setting/Setting/company_setting', 'refresh');  
            }       
            
        
            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('setting_definition/settings_definition');
        }
 }

//end of saving company



public function save_expense(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    echo $id;
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        //$details=$_POST['details'];
        $this->session->set_userdata('details',$_POST['details']);
        $this->session->set_userdata('amount',$_POST['amount']);
        $this->session->set_userdata('date',$_POST['date']);
        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        $this->db->where('id',$id);
        $query=$this->db->get('expenses');
        $result=$query->result_array();

        
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $this->session->userdata('details')){
        $data=array(
                'description'=>$this->session->userdata('details'),
                'amount'=>$this->session->userdata('amount'),
                'date'=>$this->session->userdata('date'),
                'cashier'=>$cashier,
                'id'=>$id,
                'location'=>$sessionlocation
                
            );
            $this->db->insert('expenses',$data);
            $success="Expense saved successfully";
            $this->session->set_userdata('success',$success);
            redirect('expenses/expenses/index/', 'refresh');
            
            $this->session->unset_userdata('details');
            $this->session->unset_userdata('amount');
            $this->session->unset_userdata('date');

            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('expense_definition/expenses');
        }
 }
        
}

