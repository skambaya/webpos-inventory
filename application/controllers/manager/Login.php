<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index(){
		$this->load->view('manager_panel/login');
	}
	public function manager_check(){
		$username=$_POST['username'];
		$password= hash('sha256', $_POST['password']);
		//echo $username;		
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','1');
		$query=$this->db->get('manager');

		//$query = $this->db->get_where('admin', array('username' => $username, 'password' => $password));
		//echo  '<pre>';
		if ($query->num_rows()>0){
			$result=$query->result_array();
		//print_r($result[0]['uid']); echo '&nbsp'; print_r($result[0]['username']);
		$this->session->set_userdata('sid',$result[0]['uid']);
		$this->session->set_userdata('sname',$result[0]['fullname']);
		$this->session->set_userdata('smenu',$result[0]['menu']);
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		//set user profile menu starts
		$this->db->where('role',"manager");
		$profile=$this->db->get('profiles');
		$resultprofile=$profile->result_array();
		$this->session->set_userdata('smenu',$resultprofile[0]['menu']);
		//set user profile menu ends
		Echo 'Current user:';
		print_r('  '.$sessionname. '   , Id:  '. $sessionid. ' ' .'Date/time: '); echo date("d/m/y" ." "); echo date("h:i:sa");
		$this->load->view('manager_panel/dashboard');
		}
		else{
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			$this->load->view('manager_panel/login');
		}
		
   
	}
	public function log_out(){
		session_destroy();
		$this->load->view('welcome_page');
	}
}
