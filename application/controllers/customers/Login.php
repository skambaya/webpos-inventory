<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	
//Start of Sample code for checking session status
	public function checkingsessionstatus(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			echo 'good to go!';
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}
//End of Sample code for checking session status

public function statement_report(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('customer_definition/statement_report');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}


 //Debtor's full statement  session starts
        public function debtor_full_statement(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        echo "Location: ". "All locations";
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //$this->db->where('location',$sessionlocation);

            $this->db->where('invoice !=',"CashSale");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('invoiceamount',$debtslist[0]['salessum']);

            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$debtslist[0]['amountpaid']);
            
            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('due'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('due',$debtslist[0]['due']);
            
            
            
            //$this->db->where('location',$sessionlocation);
            $this->db->where('invoice !=',"CashSale");
            $query=$this->db->get('customeraccount');
            $result['debtslist']=$query->result_array();
            if($query->num_rows()>0){
            $fromdate="Begining ";
            $todate="Now";
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('customer_definition/debtors_statement_view',$result);
               }
            else{
            	echo "Invoice details not found!";
                $this->load->view('customer_definition/statement_report');
            }
           
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Debtor's full statement session ends


    //Debtors statement by date by location session starts
        public function debtor_statement_by_date_by_location(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');

        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //$this->db->where('location',$sessionlocation);

            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
                //Summation of all fields starts

            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('invoiceamount',$debtslist[0]['salessum']);
            

            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$debtslist[0]['amountpaid']);
            

            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('due'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('due',$debtslist[0]['due']);
            
            
            //$this->db->where('location',$sessionlocation);
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            $query=$this->db->get('customeraccount');
            if($query->num_rows()>0){
            $result['debtslist']=$query->result_array();
            $fromdate="Begining ";
            $todate="Now";
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate ."Location".$sessionlocation. "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('customer_definition/debtors_statement_view',$result);
           }else{
           	echo "Invoice details not found!";
                $this->load->view('customer_definition/statement_report');
           }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Debtors statement by date by location statement session ends



    //Debtors statement by date by TIN session starts
        public function debtor_statement_by_date_by_tin(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $tinno=$_POST['tinno'];
      
        echo "Customer TIN : ". $tinno;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
             //Summation of all fields starts
            //$this->db->where('location',$sessionlocation);

            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $tinno=$_POST['tinno'];
                //Summation of all fields starts

            $this->db->where('buyer_tin',$tinno);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('invoiceamount',$debtslist[0]['salessum']);
            

            $this->db->where('buyer_tin',$tinno);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('amountpaid',$debtslist[0]['amountpaid']);
            

            $this->db->where('buyer_tin',$tinno);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('due'); 
            $this->db->from('customeraccount');      
            $debtslist= $this->db->get()->result_array();
            $this->session->set_userdata('due',$debtslist[0]['due']);
            
            
            //$this->db->where('location',$sessionlocation);
            $this->db->where('buyer_tin',$tinno);
            $this->db->where('sale_date >=',$fromdate);
            $this->db->where('sale_date <=',$todate);
            $this->db->where('invoice !=',"CashSale");
            $query=$this->db->get('customeraccount');
            if($query->num_rows()>0){
            $result['debtslist']=$query->result_array();
            $fromdate="Begining ";
            $todate="Now". "Customer TIN :".$tinno ;
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('customer_definition/debtors_statement_view',$result);
           }else{
               echo "Invoice details not found!";
                $this->load->view('customer_definition/statement_report');
           }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //Debtors statement by date by TIN statement session ends


	
	//start of sample code for saving data to DB
public function sampledatasavingtoDB(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$fullname=$_POST['fullname'];
		$email=$_POST['email'];
		$username=$_POST['username'];
		$password= $_POST['password'];
		$role= $_POST['role'];
		$status= $_POST['status'];
		//echo $fullname;
		$this->db->where('username',$username);
		//$this->db->where('password',$password);
		$query=$this->db->get($role);
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if user is found, update existing data
			//die('user exists, updated!');
			$data=array(
				'fullname'=>$fullname,
				'email'=>$email,
				'username'=>$username,
				'password'=>$password,
				'status'=>$status
			);
			$this->db->where('username',$username);
			$this->db->update($role,$data);			
			$this->load->view('user_definition/user_definition');
			echo  'User '.'"'.$fullname .'" '. ' exists and updated!';
		}
		else{
			//user not found
			//saving new user starts here
			$data=array(
				'fullname'=>$fullname,
				'email'=>$email,
				'username'=>$username,
				'password'=>$password,
				'status'=>$status
			);
			$this->db->insert($role,$data);
			$this->load->view('user_definition/user_definition');
			echo 'New user '.'"'.$fullname .'" '.' added!';
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of sample code for saving data to DB
	
	//Start of saving user
	
		//End of Saving user

		//Start of customer definition session
		public function customer_definition(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('/customer_definition/customer_definition');
		}
		else{
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');
		}
	}
//End of customer definition session

	//Start of customer saving to DB
	public function save_customer(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$customername=$_POST['customername'];
		$tin=$_POST['tin'];
		$vrn=$_POST['vrn'];
		$address= $_POST['address'];
		$telephone= $_POST['telephone'];
		$status= $_POST['status'];
		//echo $fullname;
		$this->db->where('tin',$tin);
		//$this->db->where('password',$password);
		$query=$this->db->get('customer');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if user is found, update existing data
			//die('user exists, updated!');
			$data=array(
				'name'=>$customername,
				'tin'=>$tin,
				'vrn'=>$vrn,
				'address'=>$address,
				'telephone'=>$telephone,
				'status'=>$status
			);
			$this->db->where('tin',$tin);
			$this->db->update('customer',$data);			
			//$this->load->view('customer_definition/customer_definition');
			//echo  'Customer '.'"'.$customername .'" '. ' exists and updated!';
			$this->session->set_userdata('success'," Done, " . $customername . " " . " exists and updated! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/customer_definition','Refresh');
		}
		else{
			//user not found
			//saving new user starts here
			$data=array(
				'name'=>$customername,
				'tin'=>$tin,
				'vrn'=>$vrn,
				'address'=>$address,
				'telephone'=>$telephone,
				'status'=>$status
			);
			$this->db->insert('customer',$data);
			$this->load->view('customer_definition/customer_definition');
			echo 'New customer '.'"'.$customername .'" '.' added!';
			$this->session->set_userdata('success'," Done, " . $customername . " " . " added! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/customer_definition','Refresh');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Customer saving to DB


		//Start of Finding customer
	public function find_customer(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$tin=$_POST['tin'];
		//echo $fullname;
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
			$this->load->view('customer_definition/find_customer');

		}
		else{
			//customer not found
			//print_r('nOT FOUND');
			$this->session->set_userdata('success'," Customer , " . $customername . " " . " Not found! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/customer_definition','Refresh');

		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}
		

	//End of Find customer


		//Start of Deleting customer
	public function delete_customer($customer_id=''){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" ){
			//echo or load your view below
		
		//echo $fullname;
		$this->db->where('id',$customer_id);
		//$this->db->where('password',$password);
		$query=$this->db->get('customer');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if customer is found, update existing data
	        $this->db->where('id',$customer_id);
	        $this->db->delete('customer');

	        $this->session->set_userdata('success'," Customer with id : " . $customer_id . " " . " Found and deleted! ");	
			$query=$this->db->get('customer');
			$result['customerlist']=$query->result_array();
			if($query->num_rows()>0){
				print_r($this->session->userdata('success'));
			$this->load->view('customer_definition/list_customers',$result);
			
		}
	}else{
			//customer not found
			//print_r('nOT FOUND');
			$this->session->set_userdata('success'," Customer , " . $customername . " " . " Not found! ");	
			print_r($this->session->userdata('success'));
			redirect('customers/login/list_customers','Refresh');

		}
	}
}
	

	//End of Delete customer





	//Start of Finding supplier
	public function find_supplier(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$tin=$_POST['tin'];
		//echo $fullname;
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
			$this->load->view('customer_definition/find_supplier');

		}
		else{
			//supplier not found
			//print_r('nOT FOUND');
			$this->session->set_userdata('success'," Supplier , " . $customername . " " . " Not found! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/supplier_definition','Refresh');

		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}
		

	//End of Find supplier

		//Start of supplier saving to DB
	public function save_supplier(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$suppliername=$_POST['suppliername'];
		$tin=$_POST['tin'];
		$vrn=$_POST['vrn'];
		$address= $_POST['address'];
		$telephone= $_POST['telephone'];
		$status= $_POST['status'];
		//echo $fullname;
		$this->db->where('tin',$tin);
		//$this->db->where('password',$password);
		$query=$this->db->get('supplier');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if user is found, update existing data
			//die('user exists, updated!');
			$data=array(
				'name'=>$suppliername,
				'tin'=>$tin,
				'vrn'=>$vrn,
				'address'=>$address,
				'telephone'=>$telephone,
				'status'=>$status
			);
			$this->db->where('tin',$tin);
			$this->db->update('supplier',$data);			
			//$this->load->view('customer_definition/customer_definition');
			//echo  'Customer '.'"'.$customername .'" '. ' exists and updated!';
			$this->session->set_userdata('success'," Done, " . $suppliername . " " . " exists and updated! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/supplier_definition','Refresh');
		}
		else{
			//user not found
			//saving new user starts here
			$data=array(
				'name'=>$suppliername,
				'tin'=>$tin,
				'vrn'=>$vrn,
				'address'=>$address,
				'telephone'=>$telephone,
				'status'=>$status
			);
			$this->db->insert('supplier',$data);
			$this->load->view('customer_definition/supplier_definition');

			echo 'New supplier '.'"'.$suppliername .'" '.' added!';
			$this->session->set_userdata('success'," Done, " . $suppliername . " " . " added! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('customers/login/supplier_definition','Refresh');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of supplier saving to DB

		//Start of supplier definition session
		public function supplier_definition(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('/customer_definition/supplier_definition');
		}
		else{
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');
		}
	}
//End of supplier definition session


		public function log_out(){
		session_destroy();
		$this->session->unset_userdata('sname');
		$this->session->unset_userdata('sid');
		$this->session->unset_userdata('smenu');
		$this->session->unset_userdata('slocation');
		clearstatcache();
		session_unset();
		$this->load->view('welcome_page');
	}

		//List All customers session starts
		public function list_customers(){
        $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$query=$this->db->get('customer');
			$result['customerlist']=$query->result_array();
			$this->load->view('customer_definition/list_customers',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//list all customers session ends


	

	//List All suppliers session starts
		public function list_suppliers(){
        $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$query=$this->db->get('supplier');
			$result['supplierlist']=$query->result_array();
			$this->load->view('customer_definition/list_suppliers',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//list all suppliers session ends

	//Start of Deleting supplier
	public function delete_supplier($supplier_id=''){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" ){
			//echo or load your view below
		
		//echo $fullname;
		$this->db->where('id',$supplier_id);
		//$this->db->where('password',$password);
		$query=$this->db->get('supplier');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if customer is found, update existing data
	        $this->db->where('id',$supplier_id);
	        $this->db->delete('supplier');

	        $this->session->set_userdata('success'," Supplier with id : " . $supplier_id . " " . " Found and deleted! ");	
			$query=$this->db->get('supplier');
			$result['supplierlist']=$query->result_array();			
			if($query->num_rows()>0){
				print_r($this->session->userdata('success'));
			$this->load->view('customer_definition/list_suppliers',$result);
			
		}
	}else{
			//customer not found
			//print_r('nOT FOUND');
			$this->session->set_userdata('success'," Supplier , " . $customername . " " . " Not found! ");	
			print_r($this->session->userdata('success'));
			redirect('customers/login/list_suppliers','Refresh');

		}
	}
}
	

	//End of Delete supplier


	//Start of Product code
	
	//Product code status ends
}
