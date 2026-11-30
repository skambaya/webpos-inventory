<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Emailsender extends CI_Controller {

	public function index(){
//sennding email starts
$this->load->library('email');

$this->email->from('ricagrovet@ricagrovet.com', 'Webpos');
$this->email->to('ymollel@gmail.com');
$this->email->cc('ricagrovet@ricagrovet.com');
$this->email->bcc('ricagrovet@ricagrovet.com');

$this->email->subject('Email Test');
$this->email->message('Testing the email class.');

$this->email->send();

//sennding email ends
		//$this->load->view('user_panel/login');
	}
}