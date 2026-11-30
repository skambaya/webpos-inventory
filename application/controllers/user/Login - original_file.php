<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index(){
		$this->load->view('admin_panel/login');
	}
	public function admin_check(){
		$username=$_POST['username'];
		$password= $_POST['password'];
		//echo $username;		
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','1');
		$query=$this->db->get('admin');

		//$query = $this->db->get_where('admin', array('username' => $username, 'password' => $password));
		//echo  '<pre>';
		if ($query->num_rows()>0){
			$result=$query->result_array();
		$this->session->set_userdata('sid',$result[0]['uid']);
		$this->session->set_userdata('sname',$result[0]['fullname']);
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		//set user profile menu starts
		$this->db->where('role',"administrator");
		$query=$this->db->get('profiles');
		$result=$query->result_array();
		$this->session->set_userdata('smenu',$result[0]['menu']);
		$custom_menu=$this->session->userdata('smenu');
		//set user profile menu ends
		Echo 'Current user:';
		print_r('  '.$sessionname. '   , Id:  '. $sessionid. ' ' .'Date '); echo date("d/m/y" ." "); echo date("h:i:sa");
		$this->load->view('admin_panel/dashboard');
		}
		else{
			print_r('Incorrect credentials, Login again...!');
			$this->load->view('admin_panel/login');
		}
		
   
	}
	public function log_out(){
		session_destroy();
		$this->load->view('welcome_page');
	}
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



	public function user_definition(){
    $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('user_definition/user_definition');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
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
	public function save_user(){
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
			$this->load->view('customer_definition/customer_definition');
			echo  'Customer '.'"'.$customername .'" '. ' exists and updated!';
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
			print_r('nOT FOUND');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find customer

		//Start of Finding user
	public function find_user(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$username=$_POST['username'];
		$role=$_POST['role'];
		//echo $fullname;
		$this->db->where('username',$username);
		//$this->db->where('password',$password);
		$query=$this->db->get($role);
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if user is found, update existing data
			$this->session->set_userdata('fullname',$result['0']['fullname']);
			$this->session->set_userdata('email',$result['0']['email']);
			$this->session->set_userdata('username',$result['0']['username']);
			$this->session->set_userdata('password',$result['0']['password']);
			$this->session->set_userdata('status',$result['0']['status']);
		

			$fullname=$this->session->userdata('fullname');
			$email=$this->session->userdata('email');
			$username=$this->session->userdata('username');
			$password=$this->session->userdata('password');
			$status=$this->session->userdata('status');

			$this->load->view('user_definition/find_user');

		}
		else{
			//user not found
			print_r('nOT FOUND');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find user


		//Start of Finding Product
	public function find_product(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
			$this->session->set_userdata('productname',$result['0']['productname']);
			$this->session->set_userdata('barcode',$result['0']['barcode']);
			$this->session->set_userdata('description',$result['0']['description']);
			$this->session->set_userdata('category',$result['0']['category']);
			$this->session->set_userdata('tax',$result['0']['tax']);
			$this->session->set_userdata('stock',$result['0']['stock']);
			$this->session->set_userdata('selling_price',$result['0']['selling_price']);
			$this->session->set_userdata('buying_price',$result['0']['buying_price']);
			$this->session->set_userdata('expiry',$result['0']['expiry']);
			$this->session->set_userdata('image',$result['0']['image']);
			$this->session->set_userdata('status',$result['0']['status']);
			
		

			$productname=$this->session->userdata('productname');
			$barcode=$this->session->userdata('barcode');
			$description=$this->session->userdata('description');
			$category=$this->session->userdata('category');
			$tax=$this->session->userdata('tax');
			$stock=$this->session->userdata('stock');
			$selling_price=$this->session->userdata('selling_price');
			$buying_price=$this->session->userdata('buying_price');
			$expiry=$this->session->userdata('expiry');
			$image=$this->session->userdata('image');

			$this->load->view('product_definition/find_product');

		}
		else{
			//user not found
			print_r('nOT FOUND');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find Product


		//Start of Product saving to DB
	public function save_product(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$productname=$_POST['description'];
		$barcode=$_POST['barcode'];
		$details=$_POST['details'];
		$taxgroup= $_POST['taxgroup'];
		$sellingprice=$_POST['sellingprice'];
		$buyingprice= $_POST['buyingprice'];
		$qty= $_POST['qty'];
		$expiry= $_POST['expiry'];
		$category= $_POST['category'];
		$image= $_POST['image'];
		$status= $_POST['status'];
		//echo $fullname;
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if products is found, update existing data
			$data=array(
				'productname'=>$productname,
				'barcode'=>$barcode,
				'description'=>$details,
				'category'=>$category,
				'tax'=>$taxgroup,
				'stock'=>$qty,
				'selling_price'=>$sellingprice,
				'buying_price'=>$buyingprice,
				'expiry'=>$expiry,
				'image'=>$image,
				'status'=>$status
			);
			$this->db->where('barcode',$barcode);
			$this->db->update('products',$data);			
			$this->load->view('product_definition/product_definition');
			echo  'Product '.'"'.$productname .'" '. ' exists and updated!';
		}
		else{
			//product not found
			//saving new product starts here
			$data=array(
				'productname'=>$productname,
				'barcode'=>$barcode,
				'description'=>$details,
				'category'=>$category,
				'tax'=>$taxgroup,
				'stock'=>$qty,
				'selling_price'=>$sellingprice,
				'buying_price'=>$buyingprice,
				'expiry'=>$expiry,
				'image'=>$image,
				'status'=>$status
			);
			$this->db->insert('products',$data);
			$this->load->view('product_definition/product_definition');
			echo 'New product '.'"'.$productname .'" '.' added!';
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Product saving to DB

    //Product definition check status starts
		public function product_definition(){
        $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('product_definition/product_definition');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//Product definition check status ends
}
