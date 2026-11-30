<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	public function index(){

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


	//Stock adjustment starts

public function stock_adjustment(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){


        $this->db->select_max('id');
           $query= $this->db->get('adjustment_summary');
           $result=$query->result_array();
           $prev_adj_no=($result['0']['id']);
           if(null==$prev_adj_no){$prev_adj_no=0; $curr_adj_no=001;}
            else{$curr_adj_no=$prev_adj_no+1;}
           $curr_adj_no=$prev_adj_no+1;
           $this->session->set_userdata('prev_adj',$prev_adj_no);

			//echo or load your view below
			$this->load->view('product_definition/stock_adjustment');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}

	//End of stock adjustment

	//Stock taking starts

public function stock_taking(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){


        			//echo or load your view below
			$this->load->view('product_definition/stock_taking');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}

	//End of stock taking


//Stock taking report starts

public function stock_taking_report(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){


			//echo or load your view below
			$this->load->view('product_definition/stock_taking_report');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}

	//End of stock taking report


	//Stock trace start
public function stock_trace(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){


       
			//echo or load your view below
			$this->load->view('product_definition/stock_trace');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}

	//End of stock trace

public function save_adjustment(){
    if(null==$this->session->userdata('slocation') Or null==$this->session->userdata('smenu') Or null==$this->session->userdata('sid'))
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process some details missing!";
        $this->session->set_userdata('success',$success);
    echo $success;
    echo $this->session->userdata('location');
    //exit();
    $this->load->view('product_definition/stock_adjustment');
}
else{
    $sessionname=$this->session->userdata('sname');
    $sessionid=$this->session->userdata('sid');
    $custom_menu=$this->session->userdata('smenu');
    $sessionlocation=$this->session->userdata('slocation');
    $role=$this->session->userdata('role');
    if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){            
            //Receipt number manipulation
           $this->db->select_max('id');
           $query= $this->db->get('adjustment_summary');
           $result=$query->result_array();
           $prev_adj_no=($result['0']['id']);
           if(null==$prev_adj_no){$prev_adj_no=0; $curr_adj_no=001;}
            else{$curr_adj_no=$prev_adj_no+1;}
           $curr_adj_no=$prev_adj_no+1;
            //echo or load your view below
            $this->load->helper('date');
if(isset($_POST['txtBarcode'])){
$Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$adj_id=$curr_adj_no;
$adj_date=date('Y-m-d');
$adj_time=time();
$Cashier=$sessionname;
}else{echo "nothing to post";
$success="Nothing to process..!";
$this->session->set_userdata('success',$success);
redirect('/products/Login/stock_adjustment', 'refresh');
exit();
}

            foreach ($Barcode as $key => $value) {
                //Updating stock
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $this->db->where('location',$sessionlocation);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                //$curr_stock=$stock->result_array();
                //$itemstock=$curr_stock['0']['stock'];
                //$updated_stock=$itemstock+$Quantity[$key];
                $updated_stock=$Quantity[$key];
                $this->db->where('location',$sessionlocation);
                $this->db->where('barcode',$itembarcode);
                $this->db->set('stock',$updated_stock);
                $this->db->set('Selling_price',$Selling_price[$key]);
                $this->db->set('buying_price',$Buying_price[$key]);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'buying_price'=>$Buying_price[$key],
                'adj_id'=>$adj_id,
                'adj_date'=>$adj_date,
                'adj_time'=>$adj_time,
                'cashier'=>$Cashier,
                'comment'=>"stock adjustment",
                'location'=>$sessionlocation
                
            );

   $logdata=array(
                'barcode'=>$value,
                'description'=>$Productname[$key],
                'deleted'=>0,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>$Quantity[$key],
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Adjustment",
                'stock'=>$itemstock,
                'cashier'=>$Cashier,
                'tr_date'=>$adj_date,
                'location'=>$sessionlocation     
                );


           $this->db->insert('adjustment',$data);
           $this->db->insert('product_log',$logdata);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';

}
//Save adjustment summary
$summary=array(
                'adj_date'=>$adj_date,
                'cashier'=>$Cashier,
                'comment'=>"stock adjustment",
                'location'=>$sessionlocation
                
            );


           $this->db->insert('adjustment_summary',$summary);
           $success="Success..!";
$this->session->set_userdata('success',$success);
$this->load->view('product_definition/stock_adjustment');

      
}
        
}
}
//End of saving adjustment	

public function category_definition(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('product_definition/product_categories');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}	

//saving category starts

public function save_category(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$categoryname=$_POST['category'];
			$status=$_POST['status'];
			$data=array(
				'category'=>$categoryname,
				'status'=>$status
			);
			$this->db->where('category',$categoryname);
			$query=$this->db->get('category');
			$result=$query->result_array();
			if($query->num_rows()>0){
				$this->db->where('category',$categoryname);
				$this->db->update('category',$data);
				echo "Category found and updated";
				$this->load->view('product_definition/product_categories');
			}
			else{

				$this->db->insert('category',$data);
				echo "New Category created";
				$this->load->view('product_definition/product_categories');
			}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}
	}	
	//nd of saving category ends

	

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
	


		


		//Start of Finding Product
	public function find_product(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		$barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$this->db->where('location=',$sessionlocation);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
			$this->session->set_userdata('productname',$result['0']['productname']);
			$this->session->set_userdata('barcode',$result['0']['barcode']);
			$this->session->set_userdata('description',$result['0']['description']);
			$this->session->set_userdata('batch',$result['0']['batch']);
			$this->session->set_userdata('category',$result['0']['category']);
			$this->session->set_userdata('tax',$result['0']['tax']);
			$this->session->set_userdata('stock',$result['0']['stock']);
			$this->session->set_userdata('selling_price',$result['0']['selling_price']);
			$this->session->set_userdata('buying_price',$result['0']['buying_price']);
			$this->session->set_userdata('uom',$result['0']['uom']);
			$this->session->set_userdata('pcs',$result['0']['pcs']);
			$this->session->set_userdata('expiry',$result['0']['expiry']);
			$this->session->set_userdata('image',$result['0']['image']);
			$this->session->set_userdata('status',$result['0']['status']);
			$this->session->set_userdata('location',$result['0']['location']);
		

			$productname=$this->session->userdata('productname');
			$barcode=$this->session->userdata('barcode');
			$description=$this->session->userdata('description');
			$batch=$this->session->userdata('batch');
			$category=$this->session->userdata('category');
			$tax=$this->session->userdata('tax');
			$stock=$this->session->userdata('stock');
			$selling_price=$this->session->userdata('selling_price');
			$buying_price=$this->session->userdata('buying_price');
			$uom=$this->session->userdata('uom');
			$pcs=$this->session->userdata('pcs');
			$expiry=$this->session->userdata('expiry');
			$image=$this->session->userdata('image');

			$this->load->view('product_definition/find_product');

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find Product



		//Start of Finding Product for splitting
	public function find_split_product(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		$barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$this->db->where('location=',$sessionlocation);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
			$this->session->set_userdata('productname',$result['0']['productname']);
			$this->session->set_userdata('barcode',$result['0']['barcode']);
			$this->session->set_userdata('description',$result['0']['description']);
			$this->session->set_userdata('batch',$result['0']['batch']);
			$this->session->set_userdata('category',$result['0']['category']);
			$this->session->set_userdata('tax',$result['0']['tax']);
			$this->session->set_userdata('stock',$result['0']['stock']);
			  if(($result['0']['pcs'])>0){
            $this->session->set_userdata('selling_price',(($result['0']['selling_price']*0.2) + $result['0']['selling_price'])/($result['0']['pcs']));
			$this->session->set_userdata('buying_price',($result['0']['buying_price'])/($result['0']['pcs']));
             }else{
            $this->session->set_userdata('selling_price',$result['0']['selling_price']);
            $this->session->set_userdata('buying_price',$result['0']['buying_price']);}
			$this->session->set_userdata('uom',$result['0']['uom']);
			$this->session->set_userdata('pcs',$result['0']['pcs']);
			$this->session->set_userdata('expiry',$result['0']['expiry']);
			$this->session->set_userdata('image',$result['0']['image']);
			$this->session->set_userdata('status',$result['0']['status']);
			$this->session->set_userdata('location',$result['0']['location']);
		

			$productname=$this->session->userdata('productname');
			$barcode=$this->session->userdata('barcode');
			$description=$this->session->userdata('description');
			$batch=$this->session->userdata('batch');
			$category=$this->session->userdata('category');
			$tax=$this->session->userdata('tax');
			$stock=$this->session->userdata('stock');
			$selling_price=$this->session->userdata('selling_price');
			$buying_price=$this->session->userdata('buying_price');
			$uom=$this->session->userdata('uom');
			$pcs=$this->session->userdata('pcs');
			$expiry=$this->session->userdata('expiry');
			$image=$this->session->userdata('image');

			$this->load->view('product_definition/find_split');

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/split_definition');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find Product




		//Start of Delete Product
	public function delete_product($barcode_no=''){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		//$barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode_no);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
		   $this->db->where('barcode',$barcode_no);
           $this->db->where('location=',$sessionlocation);
           $query=$this->db->get('products');
		   $curr_stock=$query->result_array();
           $itemstock=$curr_stock['0']['stock'];
           $productname=$curr_stock['0']['productname'];
           $productlocation=$curr_stock['0']['location'];

           $logdata=array(
                'barcode'=>$barcode_no,
                'description'=>$productname,
                'deleted'=>$itemstock,
                'sold'=>0,
                'purchased'=>0,
                'adjusted'=>0,
                'productin'=>0,
                'returned'=>0,
                'productout'=>0,
                'comment'=>"Deleted",
                'stock'=>$itemstock,
                'cashier'=>$sessionname,
                'tr_date'=>date("Y/m/d" ." "),
                'location'=>$productlocation     
                );
           print_r($logdata);
           $this->db->insert('product_log',$logdata);
           $this->db->where('barcode',$barcode_no);
           $this->db->where('location=',$sessionlocation);
           $this->db->delete('products');

           $this->session->set_userdata('success',"Product with barcode :".$barcode_no ." Found and deleted! ");
		   $this->load->view('product_definition/product_definition');

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Delete Product

		//Start of View Product
	public function view_product($barcode_no=''){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		//$barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode_no);
		$this->db->where('location=',$sessionlocation);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
           $result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
				$this->session->set_userdata('totalitems',$result[0]['stock']);
                $this->session->set_userdata('buyingtotal',$result[0]['buying_price']);
                $this->session->set_userdata('sellingtotal',$result[0]['selling_price']);
                $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}

			

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of View Product





		//Start of filter like Product
	public function filter_like_product(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		 if(isset($_POST['offset']) and isset($_POST['limit'])){
			$offset=$_POST['offset'];
			$limit=$_POST['limit'];
			$this->session->set_userdata('offset',$offset);
			$this->session->set_userdata('limit',$limit);
            }else{
           	$limit=100;
            $offset=0;
            $this->session->set_userdata('offset',$offset);
			$this->session->set_userdata('limit',$limit);
           }
		$txtfilter=$_POST['txtfilter'];
		$this->db->like('productname',$txtfilter);
		//$this->db->where('location=',$sessionlocation);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found

           $result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
				//admin listing starts
            //$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('stock'); 
            $this->db->from('products');      
            $totalitems= $this->db->get()->result_array();
            $this->session->set_userdata('totalitems',$totalitems[0]['stock']);

            //$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('buying_price'); 
            $this->db->from('products');      
            $buying= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buying[0]['buying_price']);
            
            //$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('selling_price'); 
            $this->db->from('products');      
            $selling= $this->db->get()->result_array();
            $this->session->set_userdata('sellingtotal',$selling[0]['selling_price']);
                //End oof admin listing
                echo "You are viewing Items from all locations";
                $this->load->view('product_definition/list_products_elevated',$result);

            }else{//none admin listing starts
            	
            	//$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('stock'); 
            $this->db->from('products');      
            $totalitems= $this->db->get()->result_array();
            $this->session->set_userdata('totalitems',$totalitems[0]['stock']);

            //$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('buying_price'); 
            $this->db->from('products');      
            $buying= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buying[0]['buying_price']);
            
            //$this->db->where('location',$sessionlocation);
            $this->db->like('productname',$txtfilter);
            $this->db->select_sum('selling_price'); 
            $this->db->from('products');      
            $selling= $this->db->get()->result_array();
            $this->session->set_userdata('sellingtotal',$selling[0]['selling_price']);


				//$this->session->set_userdata('totalitems',$result[0]['stock']);
                //$this->session->set_userdata('buyingtotal',$result[0]['buying_price']);
                //$this->session->set_userdata('sellingtotal',$result[0]['selling_price']);
                echo "You are viewing Items from current location";
                //$this->load->view('product_definition/list_products_elevated',$result);
            	$this->load->view('product_definition/list_products',$result);}

			

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');

		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of filter like Product



		//Start of filter like Product normally
	public function filter_like_product_normal(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$txtfilter=$_POST['txtfilter'];
		$this->db->like('productname',$txtfilter);
		$this->db->where('location=',$sessionlocation);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
           $result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
				$this->session->set_userdata('totalitems',$result[0]['stock']);
                $this->session->set_userdata('buyingtotal',$result[0]['buying_price']);
                $this->session->set_userdata('sellingtotal',$result[0]['selling_price']);
                $this->load->view('product_definition/list_products',$result);
            }else{$this->load->view('product_definition/list_products',$result);}

			

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');

		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of filter like Product





		//Start of Finding Product name

	public function find_product_name(){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		$name=$_POST['name'];
		$this->db->like('productname',$name);
		//$this->db->where('password',$password);
		$this->db->where('location=',$sessionlocation);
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
			$this->session->set_userdata('location',$result['0']['location']);
		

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
			//print_r('NOT FOUND');
			$this->session->set_userdata('success'," Product Not found! ");
			$this->load->view('product_definition/product_definition');
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Find Product name


		//Start of Product saving to DB
	public function save_product(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$productname=$_POST['description'];
		$barcode=$_POST['barcode'];
		$details=$_POST['details'];
		$batch=$_POST['batch'];
		$taxgroup= $_POST['taxgroup'];
		$uom= $_POST['uom'];
		$pcs= $_POST['pcs'];
		$sellingprice=$_POST['sellingprice'];
		$buyingprice= $_POST['buyingprice'];
		$qty= $_POST['qty'];
		$expiry= $_POST['expiry'];
		$category= $_POST['category'];
		$image= $_POST['image'];
		$status= $_POST['status'];
		$location= $_POST['location'];
		//echo $fullname;
		$this->db->where('location=',$sessionlocation);
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
          if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
			//if products is found, update existing data
			$data=array(
				'productname'=>$productname,
				'barcode'=>$barcode,
				'description'=>$details,
				'batch'=>$batch,
				'category'=>$category,
				'tax'=>$taxgroup,
				'stock'=>$qty,
				'selling_price'=>$sellingprice,
				'buying_price'=>$buyingprice,
				'uom'=>$uom,
				'pcs'=>$pcs,
				'expiry'=>$expiry,
				'image'=>$image,
				'status'=>$status,
				'location'=>$sessionlocation
			);
			$this->db->where('location',$sessionlocation);
			$this->db->where('barcode',$barcode);
			$this->db->update('products',$data);		
			$this->session->set_userdata('success'," Done, " . $productname . " " . " exists and updated! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('products/Login/product_definition','Refresh');
		}else{echo "You are not allowed to perfom this operation!";}
		}

		else{
			//product not found
			//saving new product starts here
			$data=array(
				'productname'=>$productname,
				'barcode'=>$barcode,
				'description'=>$details,
				'batch'=>$batch,
				'category'=>$category,
				'tax'=>$taxgroup,
				'stock'=>$qty,
				'selling_price'=>$sellingprice,
				'buying_price'=>$buyingprice,
				'uom'=>$uom,
				'pcs'=>$pcs,
				'expiry'=>$expiry,
				'image'=>$image,
				'status'=>$status,
				'location'=>$sessionlocation
			);
			$this->db->insert('products',$data);
			$this->session->set_userdata('success'," Done, " . $productname . " " . " added successful! ");
			//echo 'New product '.'"'.$productname .'" '.' added!';
			redirect('products/Login/product_definition','Refresh');
			//$this->load->view('product_definition/product_definition');
			//echo 'New product '.'"'.$productname .'" '.' added!';
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Product saving to DB


		//Start of Product saving to split to DB
	public function save_product_split(){
		$this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$productname=$_POST['description'];
		$barcode=$_POST['barcode'];
		$cartonbarcode=$_POST['cartonbarcode'];
		$details=$_POST['details'];
		$batch=$_POST['batch'];
		$taxgroup= $_POST['taxgroup'];
		$uom= "pcs";
		$pcs= $_POST['pcs'];
		$sellingprice=$_POST['sellingprice'];
		$buyingprice= $_POST['buyingprice'];
		$qty= $_POST['qty']*$_POST['pcs'];
		$expiry= $_POST['expiry'];
		$category= $_POST['category'];
		$image= $_POST['image'];
		//$status= $_POST['status'];
		$location= $_POST['location'];
		//echo $fullname;
		$this->db->where('location=',$sessionlocation);
		$this->db->where('barcode',$barcode);
		//$this->db->where('password',$password);
		$query=$this->db->get('products');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
          if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
			//if products is found, update existing data
			$this->db->where('location',$sessionlocation);
			$this->db->where('barcode',$barcode);
			$this->db->where('uom',"pcs");
			$stock=$this->db->get('products');
            $curr_stock=$stock->result_array();
            $itemstock=$curr_stock['0']['stock'];
            $pcsqty=$pcs;
            $updated_stock=$itemstock+$qty;



			$data=array(
				'stock'=>$updated_stock,
				'selling_price'=>$sellingprice,
				'buying_price'=>$buyingprice,
				'uom'=>$uom,
				'pcs'=>1,
				'expiry'=>$expiry
				//'status'=>$status,

			);
			$this->db->where('location',$sessionlocation);
			$this->db->where('barcode',$barcode);
			$this->db->where('uom',"pcs");
			$this->db->update('products',$data);
            
            $this->db->where('location',$sessionlocation);
			$this->db->where('barcode',$cartonbarcode);
			$this->db->where('uom',"carton");
			$this->db->delete('products');


			$this->session->set_userdata('success'," Done, " . $productname . " " . " splitted successful! ");	
			//$this->load->view('product_definition/product_definition');
			redirect('products/Login/product_split_definition','Refresh');
		}else{echo "You are not allowed to perfom this operation!";}
		}

		else{
			//product not found
			//saving new product starts here
			$this->session->set_userdata('success',"Something went wrong, recheck the item in manage products! ");
			//echo 'New product '.'"'.$productname .'" '.' added!';
			redirect('products/Login/product_split_definition','Refresh');
			//$this->load->view('product_definition/product_definition');
			//echo 'New product '.'"'.$productname .'" '.' added!';
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Product saving to DB

		//Product split definition check status starts
		public function product_split_definition(){
        $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
			$this->load->view('product_definition/split_definition');
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//Product split definition check status ends

	 //Save stock taking starts
		public function save_stock_taking(){
        $this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$type=$_POST['type'];
		$stockdate=$_POST['stockdate'];
        $this->db->where('created_at',$stockdate);
        $this->db->where('type',$type);
        $query=$this->db->get('stock_taking');
		$result=$query->result_array();
		//checking the existence of the stock report first
		if($query->num_rows()>0){
			//if stock report is found
			echo "Stock taking is already perfomed, process terminated!";
			//echo or load your view below
			$this->load->view('product_definition/stock_taking');
		}else{
			

			$sql = "INSERT INTO stock_taking (productname,barcode,description,category,tax,stock,selling_price,buying_price,expiry,batch,status,location,uom,pcs,created_at,type,created_by)
        SELECT productname,barcode,description,category,tax,stock,selling_price,buying_price,expiry,batch,status,location,uom,pcs, ?, ?,?
        FROM products";
        $this->db->query($sql, [$stockdate, $type,$sessionname]);
			//echo or load your view below
		echo $type."  ". $stockdate ."  ";

			echo "Success!";
        //echo or load your view below
			$this->load->view('product_definition/stock_taking');
		}
			
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//Save stock taking ends


	 //Undo stock taking starts
		public function undo_stock_taking(){
        $this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$type=$_POST['type'];
		$stockdate=$_POST['stockdate'];
        $this->db->where('created_at',$stockdate);
        $this->db->where('type',$type);
        $query=$this->db->get('stock_taking');
		$result=$query->result_array();
		//checking the existence of the stock first
		if($query->num_rows()>0){
			//if stock is found
			$this->db->where('created_at',$stockdate);
            $this->db->where('type',$type);
            $this->db->delete('stock_taking');
			echo "The selected stock taking report is deleted successful!";
			//echo or load your view below
			$this->load->view('product_definition/stock_taking');
		}else{
			
			echo "Selected stock taking not found, nothing processed!";
            //echo or load your view below
			$this->load->view('product_definition/stock_taking');
		}
			
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//Undo stock taking ends



	//View stock taking report starts
		public function view_stock_taking_report(){
        $this->session->unset_userdata('success');
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
		$type=$_POST['type'];
		$stockdate=$_POST['stockdate'];
        $this->db->where('created_at',$stockdate);
        $this->db->where('type',$type);
         
        $this->session->set_userdata('stocktype',$type);
        $this->session->set_userdata('stockdate',$stockdate);

        $query=$this->db->get('stock_taking');
		$result=$query->result_array();
		//checking the existence of the stock first
		if($query->num_rows()>0){
			//if stock is found
			$this->db->where('created_at',$stockdate);
            $this->db->where('type',$type);
            $query=$this->db->get('stock_taking');
		    $result=$query->result_array();
           $result['productlist']=$query->result_array();
			//echo or load your view below
			$this->load->view('product_definition/list_stock_taking',$result);
		}else{
			
			echo "Selected stock taking not found!";
            //echo or load your view below
			$this->load->view('product_definition/stock_taking_report');
		}
			
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//View stock taking report ends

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

	//stock page check session starts
		public function stock_page(){			
        $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
         
          if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager"  or $this->session->userdata('role')=="storekeeper"){
            $this->load->view('product_definition/stock_elevated');
            }else{$this->load->view('product_definition/stock');
        }

			
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//stock page check session ends

	//List products by barcode starts
		public function list_by_barcode(){
//Checking session
    $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		 if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="storekeeper" or $this->session->userdata('role')=="manager"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
    $barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode);
		$this->db->where('location',$sessionlocation);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}	
    //List products by barcode ends

	//List products by branch starts
		public function list_by_branch(){
//Checking session
    $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		 if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
		$tmplocation=$_POST['location'];
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
    //$barcode=$_POST['barcode'];
		//$this->db->where('barcode',$barcode);
		$this->db->where('location',$sessionlocation);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}	
    //List products by branch ends

	//List products by qty starts
		public function list_by_qty(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
    $stock=$_POST['stock'];
    $this->db->where('location',$sessionlocation);    
		$this->db->where('stock <=',$stock);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//List products by qty ends


	//Start of Delete Category
	public function delete_category($category_id=''){
		$sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
		$role=$this->session->userdata('role');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $role=="admin" Or $role=="owner"){
			//echo or load your view below
		//$barcode=$_POST['barcode'];
		$this->db->where('id',$category_id);
		//$this->db->where('password',$password);
		$query=$this->db->get('category');
		$result=$query->result_array();
		//checking the existence of the product first
		if($query->num_rows()>0){
			//if product is found
           $this->db->where('id',$category_id);
           $this->db->delete('category');
           $query=$this->db->get('category');
			$result=$query->result_array();
			if($query->num_rows()>0){
			$result['productlist']=$query->result_array();
			 print_r("Category Found and deleted! ");
	     $this->load->view('product_definition/list_category',$result);
		}

		}
		else{
			//user not found
			//print_r('NOT FOUND');
			 $query=$this->db->get('category');
			$result=$query->result_array();
			$result['productlist']=$query->result_array();
			 print_r("Category not found! ");
			  $this->load->view('product_definition/list_category',$result);
		}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

		}

	//End of Delete Category


	//List category starts
		public function list_category(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $query=$this->db->get('category');
			$result=$query->result_array();
			if($query->num_rows()>0){
			$result['productlist']=$query->result_array();
	     $this->load->view('product_definition/list_category',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
}
	
//List category ends

	//List products by category starts
		public function list_by_category(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		 if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
     $category=$_POST['category'];
     $this->db->where('location',$sessionlocation);
		$this->db->where('category',$category);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//List products by category ends


	//Trace all products starts
		public function trace_all(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
        echo "Location: ". $sessionname;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
     //$this->db->where('location',$sessionname);

            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $this->db->where('tr_date >=',$fromdate);
            $this->db->where('tr_date <=',$todate);
			$query=$this->db->get('product_log');
			$result['productlist']=$query->result_array();
            $this->load->view('product_definition/list_products_trace',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//Trace all products ends


	//Trace by item name starts
		public function trace_by_name(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
        echo "Location: ". $sessionname;
        $description=$_POST['description'];
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
     //$this->db->where('location',$sessionname);

            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $this->db->where('tr_date >=',$fromdate);
            $this->db->where('tr_date <=',$todate);
			$this->db->like('description',$description);
			$query=$this->db->get('product_log');
			$result['productlist']=$query->result_array();
            $this->load->view('product_definition/list_products_trace',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//Trace by item name ends

	//Trace by item code starts
		public function trace_by_barcode(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
        echo "Location: ". $sessionname;
        $barcode=$_POST['barcode'];
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
     //$this->db->where('location',$sessionname);

            $fromdate=$_POST['fromdate'];
            $todate=$_POST['enddate'];
            $this->db->where('tr_date >=',$fromdate);
            $this->db->where('tr_date <=',$todate);
			$this->db->like('barcode',$barcode);
			$query=$this->db->get('product_log');
			$result['productlist']=$query->result_array();
            $this->load->view('product_definition/list_products_trace',$result);
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//Trace by item code ends

	//Stock by barcode all regions starts
	public function list_by_barcode_all(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$sessionlocation=$this->session->userdata('slocation');
        echo "Location : ". " All locations/branches ";
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
     $barcode=$_POST['barcode'];
		$this->db->where('barcode',$barcode);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}

	//Stock by barcode all regions ends

	//Stock by barcode by location starts
public function list_by_barcode_by_location(){
//Checking session
                $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		 if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation ;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $barcode=$_POST['barcode'];
            $this->db->where('location',$sessionlocation);
		    $this->db->where('barcode',$barcode);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			echo " | Barcode : ". $barcode;
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//Stock by barcode by location ends

	//List products by expiry starts
		public function list_by_expiry(){
//Checking session
    $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner" or $this->session->userdata('role')=="manager" or $this->session->userdata('role')=="storekeeper"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
    $expiry=$_POST['expiry'];
    $this->db->where('location',$sessionlocation);
		$this->db->where('expiry <=',$expiry);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();
			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	
//List products by expiry ends


	//List All products session starts
		public function list_products(){
    $sessionname=$this->session->userdata('sname');
		$sessionid=$this->session->userdata('sid');
		$custom_menu=$this->session->userdata('smenu');
		$role=$this->session->userdata('role');
		$sessionlocation=$this->session->userdata('slocation');
        echo "Location: ". "All locations";
		if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
			//echo or load your view below
            if(isset($_POST['offset']) and isset($_POST['limit'])){
			$offset=$_POST['offset'];
			$limit=$_POST['limit'];

            }else{
           	$limit=100;//ending at
            $offset=0;//starting at
             $this->session->set_userdata('offset',$offset);
			$this->session->set_userdata('limit',$limit);
           }
                       

			if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('stock'); 
            //$this->db->from('products',$limit,$offset); 
            $this->db->from('products');      
            $totalitems= $this->db->get()->result_array();
            $this->session->set_userdata('totalitems',$totalitems[0]['stock']);

            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('buying_price'); 
            //$this->db->from('products',$limit,$offset); 
            $this->db->from('products');     
            $buying= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buying[0]['buying_price']);
            
            //$this->db->where('location',$sessionlocation);
            $this->db->select_sum('selling_price'); 
            //$this->db->from('products',$limit,$offset);
            $this->db->from('products');      
            $selling= $this->db->get()->result_array();
            $this->session->set_userdata('sellingtotal',$selling[0]['selling_price']);


			//$this->db->where('location',$sessionlocation);
			//$query=$this->db->get('products',$limit,$offset);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();

            $this->load->view('product_definition/list_products_elevated',$result);
            }else{$this->db->where('location',$sessionlocation);
            $this->db->select_sum('stock'); 
            //$this->db->from('products',$limit,$offset);
            $this->db->from('products');      
            $totalitems= $this->db->get()->result_array();
            $this->session->set_userdata('totalitems',$totalitems[0]['stock']);

            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('buying_price'); 
            //$this->db->from('products',$limit,$offset); 
            $this->db->from('products');     
            $buying= $this->db->get()->result_array();
            $this->session->set_userdata('buyingtotal',$buying[0]['buying_price']);
            
            $this->db->where('location',$sessionlocation);
            $this->db->select_sum('selling_price'); 
            //$this->db->from('products',$limit,$offset);
            $this->db->from('products');      
            $selling= $this->db->get()->result_array();
            $this->session->set_userdata('sellingtotal',$selling[0]['selling_price']);


			$this->db->where('location',$sessionlocation);
			//$query=$this->db->get('products',$limit,$offset);
			$query=$this->db->get('products');
			$result['productlist']=$query->result_array();



            	$this->load->view('product_definition/list_products',$result);}
		}
		else{
            
			session_destroy();
			print_r('Not logged in or session has expired!');
		$this->load->view('welcome_page');

		}

	}
	//list all products session ends

	public function log_out(){
		session_destroy();
		$this->load->view('welcome_page');
	}
}
