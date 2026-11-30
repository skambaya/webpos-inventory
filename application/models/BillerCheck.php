<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class BillerCheck extends CI_Model {

	public function index(){		
		$username=$_POST['username'];
		$password= hash('sha256', $_POST['password']);
		//echo $username;		
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','1');
		$query=$this->db->get('biller');

		//$query = $this->db->get_where('admin', array('username' => $username, 'password' => $password));
		//echo  '<pre>';
		if ($query->num_rows()>0){
			$result=$query->result_array();
		$this->session->set_userdata('sid',$result[0]['uid']);
		$this->session->set_userdata('sname',$result[0]['fullname']);
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		//set user profile menu starts
		$this->db->where('role',"biller");
		$query=$this->db->get('profiles');
		$result=$query->result_array();
		$this->session->set_userdata('smenu',$result[0]['menu']);
		$custom_menu=$this->session->userdata('smenu');
		//set user profile menu ends
		Echo 'Current user:';
		print_r('  '.$sessionname. '   , Id:  '. $sessionid. ' ' .'Date '); echo date("d/m/y" ." ");
		//$this->load->view('biller_panel/dashboard');
		}
		else{
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('biller_panel/login');

		}
	}
//Fetching the current receipt for printing
 public function find_receipt_for_printing(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                            //Summation of all fields starts
            //$this->db->where('sale_date >=',$fromdate);
            //$this->db->where('sale_date <=',$todate);
            //$this->db->where('category =',$category);
            $this->db->where('stamp =',$stamp);
            $this->db->select_sum('quantity'); 
            $this->db->from('cashsales');      
            $unitssold= $this->db->get()->result_array();
            $this->session->set_userdata('totalitemssold',$unitssold[0]['quantity']);
            
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('salestotalamount',$ttl[0]['amount']);
            
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('category =',$category);
            $this->db->select_sum('vat_amount');
            $this->db->from('cashsales');
            $ttlvat= $this->db->get()->result_array();           
            $this->session->set_userdata('salesvatamount',$ttlvat[0]['vat_amount']);
            //print_r($ttl[0]['amount']);
            //Summation of all fields ends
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

//End of fetching the current receipt for printing

    //Start of getting company details
public function getCompany(){		
		$query=$this->db->get('company');
		if ($query->num_rows()>0){
			$result=$query->result_array();
		$this->session->set_userdata('company',$result[0]['company']);
		$this->session->set_userdata('tin',$result[0]['tin']);
		$this->session->set_userdata('vrn',$result[0]['vrn']);
		$this->session->set_userdata('telephone',$result[0]['telephone']);
		$this->session->set_userdata('address',$result[0]['address']);
		$this->session->set_userdata('city',$result[0]['city']);
		$this->session->set_userdata('box',$result[0]['box']);
		$company=$this->session->userdata('company');
		$tin=$this->session->userdata('tin');
		$vrn=$this->session->userdata('vrn');
		$telephone=$this->session->userdata('telephone');
		$address=$this->session->userdata('address');
		$city=$this->session->userdata('city');
		$box=$this->session->userdata('box');
		//set user profile menu starts
		
		}
		else{
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('biller_panel/login');

		}
	}
    //End of getting company details

}
?>