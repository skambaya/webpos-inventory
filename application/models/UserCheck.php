<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserCheck extends CI_Model {

	public function index(){		
			$username=$_POST['username'];
		$password= hash('sha256', $_POST['password']);
		//echo $username;		
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','1');
		$query=$this->db->get('users');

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
		/*Echo 'Current user:';
		print_r('  '.$sessionname. '   , Id:  '. $sessionid. ' ' .'Date '); echo date("d/m/y" ." ");*/
		//$this->load->view('user_panel/dashboard');
        $this->UserCheck->getStats();
		}
		else{
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('user_panel/login');

		}
	}

//Start session checking
public function check_session(){		
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And null==!$sessionlocation){	
           $this->load->model('UserCheck');
           $this->UserCheck->getCompany();
	

		/*Echo 'Current user:';
		print_r('  '.$sessionname. '   , Id:  '. $sessionid. ' ' .'Date '); echo date("d/m/y" ." ");*/
		//$this->load->view('user_panel/dashboard');
        $this->UserCheck->getStats();
		}
		else if(null==$sessionname Or null==$sessionid Or null==$custom_menu Or null==$sessionlocation){
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			session_destroy();
		    //$this->load->view('welcome_page');
			$this->load->view('user_panel/login');

		}
	}

//Session checking ends



	//Start session cconfirmation
public function confirm_session(){		
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==$sessionname Or null==$sessionid Or null==$custom_menu Or null==$sessionlocation){
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			session_destroy();
		    //$this->load->view('welcome_page');
			$this->load->view('user_panel/login');

		}
		}

//Session confirmation ends




	//Start get settings
public function get_settings(){		
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');

        if(null==!$sessionname Or null==!$sessionid Or null==!$custom_menu Or null==!$sessionlocation){
			
			$query=$this->db->get('settings');
			$result=$query->result_array();
			$this->session->set_userdata('stock_limit',$result[0]['stock_limit']);
		    $this->session->set_userdata('till_no',$result[0]['till_no']);
		    $this->session->set_userdata('allert_value',$result[0]['allert_value']);
		    $this->session->set_userdata('printer_type',$result[0]['printer_type']);
		    $stock_limit=$this->session->userdata('stock_limit');
		    $till_no=$this->session->userdata('till_no');
		    $allert_value=$this->session->userdata('allert_value');
		    $printer_type=$this->session->userdata('printer_type');


		}
		else{
			//Go back to login...
			$this->session->set_userdata('login_message',"Not logged In, Login Now...!");
			print_r($this->session->userdata('login_message'));
			$this->load->view('user_panel/login');
		}
		}

//Session get settings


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

    public function getStats(){   
    	 $sessionlocation=$this->session->userdata('slocation');
    	 if(null==!$sessionlocation){
            $this->session->unset_userdata('qtysalesstats');
            $this->session->unset_userdata('totalsalesstats');
            $this->session->unset_userdata('totalpurchasesstats');
            $this->session->unset_userdata('totalreceivablesstats');
            $this->session->unset_userdata('totalpaiddebtsstats');
            $this->session->unset_userdata('totalduestats');

    	 	if($this->session->userdata('role')=='admin' Or $this->session->userdata('role')=='owner' ){
            //Stats for admin and owner starts
    	 	//$this->db->where('location',$sessionlocation);
    	 	$this->db->where('sale_date',date('Y-m-d'));
    	 	$this->db->select_sum('quantity'); 
           $this->db->from('cashsales');         
            $qtysalesstats= $this->db->get()->result_array();
            if(null==!$qtysalesstats){
            $this->session->set_userdata('qtysalesstats',$qtysalesstats[0]['quantity']);
        }else{$this->session->set_userdata('qtysalesstats',0.00);}
            //-------------------------------------

            $this->db->where('sale_date',date('Y-m-d'));
            //$this->db->where('location',$sessionlocation);
            $this->db->where('invoice',null);
    	    $this->db->select_sum('amount'); 
            $this->db->from('cashsales');              
            $totalsalesstats= $this->db->get()->result_array();
            if(null==!$totalsalesstats){
            $this->session->set_userdata('totalsalesstats',$totalsalesstats[0]['amount']);
        }else{$this->session->set_userdata('totalsalesstats',0.00);}
            //-------------------------------------
            //$this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');             
            $totalpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpurchasesstats){
            $this->session->set_userdata('totalpurchasesstats',$totalpurchasesstats[0]['amount']);
        }else{$this->session->set_userdata('totalpurchasesstats',0.00);}

           //---------------------------------

            //$this->db->where('location',$sessionlocation);
             $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');             
            $totalpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpurchasesstats){
            $this->session->set_userdata('totalpurchasesqtystats',$totalpurchasesstats[0]['quantity']);
        }else{$this->session->set_userdata('totalpurchasesqtystats',0.00);}
           //---------------------------------

           //Paid purchases stats
            //$this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');             
            $totalpaidpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpaidpurchasesstats){
            $this->session->set_userdata('totalpaidpurchasesstats',$totalpaidpurchasesstats[0]['amountpaid']);
        }else{$this->session->set_userdata('totalpaidpurchasesstats',0.00);}
           
           //-------------------------------------
            //$this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');                
            $totalpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpurchasesstats){
            $this->session->set_userdata('totalpurchasesquantitystats',$totalpurchasesstats[0]['quantity']);
            }else{$this->session->set_userdata('totalpurchasesquantitystats',0.00);}
          //---------------------------------
           //UnPaid purchases stats
            //$this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('due'); 
            $this->db->from('supplieraccount');             
            $totalduepurchasesstats= $this->db->get()->result_array();
            if(null==!$totalduepurchasesstats){
            $this->session->set_userdata('totalduepurchasesstats',$totalduepurchasesstats[0]['due']);
        }else{$this->session->set_userdata('totalduepurchasesstats',0.00);}

           //---------------------------------
            //$this->db->where('location',$sessionlocation);
            $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');                
            $totalreceivablesstats= $this->db->get()->result_array();
            if(null==!$totalreceivablesstats){
            $this->session->set_userdata('totalreceivablesstats',$totalreceivablesstats[0]['salessum']);
            }else{$this->session->set_userdata('totalreceivablesstats',0.00);}
            //--------------------------------------
            //$this->db->where('location',$sessionlocation);
            $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');              
            $totalpaiddebtsstats= $this->db->get()->result_array();
            if(null==!$totalpaiddebtsstats){
            $this->session->set_userdata('totalpaiddebtsstats',$totalpaiddebtsstats[0]['amountpaid']);
        }else{ $this->session->set_userdata('totalpaiddebtsstats',0.00);}
            //---------------------------------------
             //$this->db->where('location',$sessionlocation);
             $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
             $this->db->select_sum('due');
           $this->db->from('customeraccount');           
            $totalduestats= $this->db->get()->result_array(); 
            if(null==!$totalduestats){     
            $this->session->set_userdata('totalduestats',$totalduestats[0]['due']);  
        }else{$this->session->set_userdata('totalduestats',0.00);}
        //End of admin stats for all locations per day
    	 	}else{
                //Stats for Other users starts
    	 	$this->db->where('location',$sessionlocation);
    	 	$this->db->where('sale_date',date('Y-m-d'));
    	 	$this->db->select_sum('quantity'); 
            $this->db->from('cashsales');            
            $qtysalesstats= $this->db->get()->result_array();
            if(null==!$qtysalesstats){
            $this->session->set_userdata('qtysalesstats',$qtysalesstats[0]['quantity']);
        }else{$this->session->set_userdata('qtysalesstats',0.00);}
            //-------------------------------------

            $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice',null);
            $this->db->where('location',$sessionlocation);
    	    $this->db->select_sum('amount'); 
            $this->db->from('cashsales');               
            $totalsalesstats= $this->db->get()->result_array();
            if(null==!$totalsalesstats){
            $this->session->set_userdata('totalsalesstats',$totalsalesstats[0]['amount']);
        }else{$this->session->set_userdata('totalsalesstats',0.00);}
            //-------------------------------------
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('amount'); 
            $this->db->from('purchases');                
            $totalpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpurchasesstats){
            $this->session->set_userdata('totalpurchasesstats',$totalpurchasesstats[0]['amount']);
            }else{$this->session->set_userdata('totalpurchasesstats',0.00);}
           //---------------------------------
           

            //-------------------------------------
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('quantity'); 
            $this->db->from('purchases');             
            $totalpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpurchasesstats){
            $this->session->set_userdata('totalpurchasesqtystats',$totalpurchasesstats[0]['quantity']);
        }else{$this->session->set_userdata('totalpurchasesqtystats',0.00);}
           //---------------------------------


            //Paid purchases stats
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('amountpaid'); 
            $this->db->from('supplieraccount');             
            $totalpaidpurchasesstats= $this->db->get()->result_array();
            if(null==!$totalpaidpurchasesstats){
            $this->session->set_userdata('totalpaidpurchasesstats',$totalpaidpurchasesstats[0]['amountpaid']);
        }else{$this->session->set_userdata('totalpaidpurchasesstats',0.00);}

          //---------------------------------
           //UnPaid purchases stats
            $this->db->where('location',$sessionlocation);
            $this->db->where('p_date',date('Y-m-d'));
            $this->db->select_sum('due'); 
            $this->db->from('supplieraccount');             
            $totalduepurchasesstats= $this->db->get()->result_array();
            if(null==!$totalduepurchasesstats){
            $this->session->set_userdata('totalduepurchasesstats',$totalduepurchasesstats[0]['due']);
        }else{$this->session->set_userdata('totalduepurchasesstats',0.00);}

           //---------------------------------

            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('salessum'); 
            $this->db->from('customeraccount');                
            $totalreceivablesstats= $this->db->get()->result_array();
            if(null==!$totalreceivablesstats){
            $this->session->set_userdata('totalreceivablesstats',$totalreceivablesstats[0]['salessum']);
            }else{$this->session->set_userdata('totalreceivablesstats',0.00);}
            //--------------------------------------
            $this->db->where('location',$sessionlocation);
            $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
            $this->db->select_sum('amountpaid'); 
            $this->db->from('customeraccount');    
            $totalpaiddebtsstats= $this->db->get()->result_array();
            if(null==!$totalpaiddebtsstats){
            $this->session->set_userdata('totalpaiddebtsstats',$totalpaiddebtsstats[0]['amountpaid']);
        }else{ $this->session->set_userdata('totalpaiddebtsstats',0.00);}
            //---------------------------------------
             $this->db->where('location',$sessionlocation);
             $this->db->where('sale_date',date('Y-m-d'));
            $this->db->where('invoice !=',"CashSale");
            $this->db->where('invoice !=',"GoodsReturn");
             $this->db->select_sum('due');
            $this->db->from('customeraccount');
            $totalduestats= $this->db->get()->result_array();  
            if(null==!$totalduestats){   
            $this->session->set_userdata('totalduestats',$totalduestats[0]['due']);
            }else{$this->session->set_userdata('totalduestats',0.00);}  

    	 	}$this->load->view('user_panel/dashboard');
    	}else{echo "Can't read statistics";}

    }


    //Start of getting company details
public function getCompany(){	
        $sessionlocation=$this->session->userdata('slocation');
        $user_city=$this->session->userdata('user_city');
        $this->db->where('city',$user_city);	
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
		$this->session->set_userdata('bank_details',$result[0]['bank_details']);
		$this->session->set_userdata('footer_note',$result[0]['footer_note']);
        $this->session->set_userdata('bearer',$result[0]['bearer']);
        $this->session->set_userdata('active_business',$result[0]['active_business']);
        $this->session->set_userdata('vfd_api_url',$result[0]['vfd_api_url']);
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
			$this->session->set_userdata('login_message',"Missing company location data...!");
			print_r($this->session->userdata('login_message'));
			redirect('user/Login/log_out');
			//$this->load->view('use/Login');

		}
	}
    //End of getting company details

}
?>