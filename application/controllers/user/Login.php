<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index(){
$sessionname=$this->session->userdata('sname');
$sessionid=$this->session->userdata('sid');
$sessionlocation=$this->session->userdata('slocation');
$role=$this->session->userdata('role');
if($sessionname !="" or $sessionid !="" Or $sessionlocation !="" Or $role !=""){
$this->load->model('UserCheck');
$this->UserCheck->check_session();
}else{      $this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('user_panel/login');
}
		//$this->load->view('user_panel/login');

	}


	public function user_check(){
     if(isset($_POST['username'])){
		$username=$_POST['username'];
		$password= hash('sha256', $_POST['password']);        
		 $this->load->model('UserCheck');
         //$this->UserCheck->get_settings();		
		//echo $username;		
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','1');
		$query=$this->db->get('users');

		//$query = $this->db->get_where('admin', array('username' => $username, 'password' => $password));
		//echo  '<pre>';
		if ($query->num_rows()>0){
			$result=$query->result_array();
		$this->session->set_userdata('sid',hash('CRC32',$result[0]['uid']));
		$this->session->set_userdata('sname',$result[0]['fullname']);
		$this->session->set_userdata('slocation',$result[0]['location']);
		$this->session->set_userdata('user_city',$result[0]['user_city']);
		$this->session->set_userdata('role',$result[0]['role']);
		$this->session->set_userdata('vfd_serial',$result[0]['vfd_serial']);		
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		//set user profile menu starts
		$this->db->where('role',$role);
		$query=$this->db->get('profiles');
		$result=$query->result_array();
		$this->session->set_userdata('smenu',$result[0]['menu']);
		$custom_menu=$this->session->userdata('smenu');
		$this->UserCheck->get_settings();
		$this->UserCheck->getCompany();
		$this->UserCheck->getStats();
		//$this->load->view('user_panel/dashboard');
		}
		else{
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('user_panel/login');

		}
	}else{ echo "Please Login, redirecting....";
          redirect('/user/Login/','refresh');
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
		$password=hash('sha1', $_POST['password']);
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
		$password= hash('sha256', $_POST['password']);
		$plainpass=$_POST['password'];
		$role= $_POST['role'];
		$status= $_POST['status'];
		$location= $_POST['location'];
		$vfd_serial= $_POST['vfd_serial'];
		$user_city= $_POST['user_city'];
		//echo $fullname;
		$this->db->where('username',$username);
		//$this->db->where('role',$role);
		//$this->db->where('password',$password);
		$query=$this->db->get('users');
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
				'status'=>$status,
				'location'=>$location,
				'vfd_serial'=>$vfd_serial,
				'role'=>$role,
				'user_city'=>$user_city
			);
			$this->db->where('username',$username);
			//$this->db->where('role',$role);
			$this->db->update('users',$data);			
			$this->load->view('user_definition/user_definition');

			//sennding email starts
$this->load->library('email');

$this->email->from('no-reply', 'Webpos-System');
$this->email->to($email);
$this->email->subject('User Account details for '. $fullname);
$this->email->message('Account details for the user :- '.$fullname .'  is : '. $username .'  And Password is  : '.$plainpass);

$this->email->send();

//sennding email ends			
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
				'status'=>$status,
				'location'=>$location,
				'vfd_serial'=>$vfd_serial,
				'role'=>$role,
				'user_city'=>$user_city

			);
			$this->db->insert('users',$data);
			$this->load->view('user_definition/user_definition');
			$this->load->library('email');

$this->email->from('no-reply', 'Webpos-System');
$this->email->to($email);
$this->email->subject('User Account details for '. $fullname);
$this->email->message('Account details for the user :- '.$fullname .'  is : '. $username .'  And Password is  : '.$plainpass);

$this->email->send();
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
		
//End of customer definition session

	//Start of customer saving to DB
	
	//End of Customer saving to DB


		//Start of Finding customer
	
	//End of Find customer

		//Start of Finding user
	public function find_user(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$username=$_POST['username'];
		//$role=$_POST['role'];
		//echo $fullname;
		$this->db->where('username',$username);
		//$this->db->where('role',$role);
		//$this->db->where('password',$password);
		$query=$this->db->get('users');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0 And $query->num_rows()<2){
			//if user is found
			$this->session->set_userdata('fullname',$result['0']['fullname']);
			$this->session->set_userdata('email',$result['0']['email']);
			$this->session->set_userdata('username',$result['0']['username']);
			$this->session->set_userdata('password',$result['0']['password']);
			$this->session->set_userdata('status',$result['0']['status']);
			$this->session->set_userdata('location',$result['0']['location']);
			$this->session->set_userdata('user_city',$result['0']['user_city']);
			$this->session->set_userdata('user_vfd',$result['0']['vfd_serial']);
		

			$fullname=$this->session->userdata('fullname');
			$email=$this->session->userdata('email');
			$username=$this->session->userdata('username');
			$password=$this->session->userdata('password');
			$status=$this->session->userdata('status');
			$location=$this->session->userdata('location');
			$user_city=$this->session->userdata('user_city');
			$user_vfd=$this->session->userdata('user_vfd');


			$this->load->view('user_definition/find_user');

		}
		else{
			//user not found
			print_r('Not found or multiple users with same username, please check users from the -List users');
			$this->load->view('user_definition/user_definition');
					}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find user


		//Start of delete user
	public function delete_user($user_id=''){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		//$role=$_POST['role'];
		$this->db->where('uid',$user_id);
		$query=$this->db->get('users');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0 And $query->num_rows()<2){
			//if user is found
		$this->db->where('uid',$user_id);
		$this->db->delete('users');

		 $query=$this->db->get('users');
			$result['productlist']=$query->result_array();
			$this->load->view('user_definition/list_users',$result);
			print_r("User deleted!");
			$user_id="xx";


		}else{print_r("Not found user for deletion!");}

		}else{print_r("You are not permitted!");}
	}

	//End of delete user


		//Start of listing user
	public function list_users(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$query=$this->db->get('users');
		$result=$query->result_array();
		//checking the existence of the user first
		if($query->num_rows()>0){
			//if user is found
            $query=$this->db->get('users');
			$result['productlist']=$query->result_array();
			$this->load->view('user_definition/list_users',$result);

		}
		else{
			//user not found
			print_r('NOT FOUND');
			$this->load->view('user_definition/list_users');
					}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of list user


	//Start of Product code
	
	//Product code status ends
}
