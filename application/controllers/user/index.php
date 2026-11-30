<?php 
$tohash="test";
//echo sha1($tohash);
echo 'To be hashed is:';
echo hash('sha1', $tohash);

?>

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class index extends CI_Controller {

	public function test_hash(){
	//$tohash="test";
//echo sha1($tohash);
//echo hash('md5', $tohash);
	}
	}