<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashsales extends CI_Controller {
    public function index(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below        
        //$result=$this->db->get('receipts_summary')->row();
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
           //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
            $this->load->view('billing/bill_definition');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

public function sales_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            echo 'Sales reports';
            $this->load->view('billing/salesreport');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}


    //List All sales session starts
        public function list_all_sales(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //$summation = $this->db->select_sum('amount');
            $x=$this->db->query("Select SUM('amount') as total");
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $this->load->view('billing/sales_report_view',$result);
            //Summation of all fields starts
            $this->db->select_sum('amount'); 
            $this->db->from('cashsales');      
            $ttl= $this->db->get()->result_array();
            print_r($ttl[0]['amount']);
            //Summation of all fields ends
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //list all sales session ends


    //List sales by date session starts
        public function sales_by_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
        $this->session->set_userdata('fromdate');
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
            $query=$this->db->get('cashsales');
            $this->db->order_by('sale_id','ASC');
            $result['saleslist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/sales_report_view',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by date session ends


    //List sales by barcode by date session starts
        public function sales_by_barcode_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $barcode=$_POST['barcode'];
                $this->db->where('barcode >=',$barcode);
        $this->db->where('sale_date >=',$fromdate);
        $this->db->where('sale_date <=',$todate);
        $this->db->order_by('sale_id','ASC');
            $query=$this->db->get('cashsales');
            $result['saleslist']=$query->result_array();
            $dates=($barcode. "  Product: "."From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('billing/sales_report_view',$result);

        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
    //sales by barcode by date session ends


    //List sales by category by date session starts
        public function sales_by_category_date(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            $fromdate=$_POST['fromdate'];
                $todate=$_POST['enddate'];
                $category=$_POST['category'];
                $this->db->where('category >=',$category);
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
    //sales by category by date session ends


//List expenses by date starts
public function sales_report_by_date(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
        $this->db->where('date >=',$fromdate);
        $this->db->where('date <=',$todate);
            $query=$this->db->get('expenses');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_expenses',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses by date

//Start of loading frame
    //public function loadframe(){
        //$this->load->view('billing/embed_search');
  //echo "Frame Loaded";
    //}

    //Start of Finding customer
    public function find_customer(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //Sale  id manipulation
            $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;           
            //echo '<div class="customer">';
            //echo 'Previous Transaction # :' .$prev_sale_no;  
            //echo '</div>';
        $tin=$_POST['tin'];
        //echo $fullname;
        $this->db->where('status',"1");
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
            $this->session->set_userdata('prev_inv',$prev_sale_no);
            $this->load->view('billing/bill_definition_buyer');

        }
        else{
            //customer not found
            //print_r('CUSTOMER NOT FOUND!');
            /*$this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');*/

            $notfound="Select customer..!";
            $this->session->set_userdata('notfound',$notfound);

            $success="Select customer first to proceed...!";
        $this->session->set_userdata('success',$success);
            //$this->load->view('billing/bill_definition');
            redirect('pos/cashsales/index', 'refresh');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find customer

        //Start of Finding item by barcode
    public function find_barcode(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
        $barcode=$_POST['barcode'];
        $this->db->where('barcode',$barcode);
        $this->db->where('status',1);
        $query=$this->db->get('products');
        $result=$query->result_array();
        //checking the existence of the product first
        if($query->num_rows()>0){
            //if product is found
            $this->session->set_userdata('productname',$result['0']['productname']);
            $this->session->set_userdata('itembarcode',$result['0']['barcode']);
            $this->session->set_userdata('itemdescription',$result['0']['description']);
            $this->session->set_userdata('itemcategory',$result['0']['category']);
            $this->session->set_userdata('itemtax',$result['0']['tax']);
            $this->session->set_userdata('selling',$result['0']['selling_price']);
            $this->session->set_userdata('buying',$result['0']['buying_price']);


            $productname=$this->session->userdata('productname');
            $itembarcode=$this->session->userdata('itembarcode');
            $itemdescription=$this->session->userdata('itemdescription');
            $itemcategory=$this->session->userdata('itemcategory');
            $itemtax=$this->session->userdata('itemtax');
            $selling=$this->session->userdata('selling');
            $buying=$this->session->userdata('buying');
            //$this->load->view('billing/bill_definition_buyer');
            echo '<pre>';
            print_r($result);

        }
        else{
            //customer not found
            print_r('NOT FOUND!');
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

        }
        

    //End of Find item by barcode

    //Start of Saving sales

public function save_sales(){
    if(null==$this->session->userdata('tin') Or null==$this->session->userdata('name') Or null==$_POST['txtProductname'])
        {
        //echo "EMpty data";
        $success="Empty Cart, Nothing to process customer details missing!";
        $this->session->set_userdata('success',$success);
    
    //exit();
    $this->load->view('billing/bill_definition');
}
else{
    $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){            
            //Receipt number manipulation
           $this->db->select_max('sale_id');
           $query= $this->db->get('receipts_summary');
           $result=$query->result_array();
           $prev_sale_no=($result['0']['sale_id']);
           $curr_sale_no=$prev_sale_no+1;
            //echo or load your view below
            $this->load->helper('date');
           $Barcode=$_POST['txtBarcode'];
$Productname=$_POST['txtProductname'];
$Selling_price=$_POST['txtPrice'];
$Quantity=$_POST['txtQty'];
$Amount=$_POST['txtAmount'];
$Buying_price=$_POST['txtBuying'];
$Discount=$_POST['txtDiscount'];
$Tax=$_POST['txtTax'];
$Category=$_POST['txtCategory'];
$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$Sale_id=$curr_sale_no;
$sale_date=date('Y-m-d');
$Cashier=$sessionname;

            foreach ($Barcode as $key => $value) {
    if($Tax[$key]=='3' Or $Tax[$key]=='5'){
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock-$Quantity[$key];
                $this->db->set('stock',$updated_stock);
                $this->db->where('barcode',$itembarcode);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>"0",
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>$Amount[$key],
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a"
                
            );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}else{
                
                $itembarcode=$value;
                $this->db->where('barcode',$itembarcode);
                $stock=$this->db->get('products');
                $curr_stock=$stock->result_array();
                $itemstock=$curr_stock['0']['stock'];
                $updated_stock=$itemstock-$Quantity[$key];
                $this->db->set('stock',$updated_stock);
                $this->db->where('barcode',$itembarcode);
                $this->db->update('products');
                //print_r($updated_stock);


   $data=array(
                'barcode'=>$value,
                'productname'=>$Productname[$key],
                'description'=>$Productname[$key],
                'selling_price'=>$Selling_price[$key],
                'quantity'=>$Quantity[$key],
                'amount'=>$Amount[$key],
                'buying_price'=>$Buying_price[$key],
                'discount'=>$Discount[$key],
                'tax'=>$Tax[$key],
                'vat_amount'=>(($Amount[$key]/1.18)*0.18),
                'category'=>$Category[$key],
                'c_tin'=>$Buyer_tin,
                'c_vrn'=>$Buyer_vrn,
                'c_name'=>$Buyer_name,
                'c_address'=>$Buyer_address,
                'net_amount'=>($Amount[$key]/1.18),
                'sale_id'=>$Sale_id,
                'sale_date'=>$sale_date,
                'cashier'=>$Cashier,
                'color'=>"n/a",
                'size'=>"n/a",
                'lpo'=>"n/a",
                'paytype'=>"n/a"
                
            );


           $this->db->insert('cashsales',$data);
           $this->db->insert('salesummary',$data);
           //$this->load->view('billing/bill_definition');
            //echo 'New Transaction '.'"'.$Barcode .'" '.' added!';
}
}

$Buyer_tin=$this->session->userdata('tin');
$Buyer_vrn=$this->session->userdata('vrn');
$Buyer_name=$this->session->userdata('name');
$Buyer_address=$this->session->userdata('address');
$buyerdata=array(
         //'sale_id'=>'', sale id is auto increment in this table!
         'buyer_tin'=>$Buyer_tin,
         'buyer_vrn'=>$Buyer_vrn,
         'buyer_name'=>$Buyer_name,
         'buyer_address'=>$Buyer_name,
         'sale_date'=>$sale_date
);
        $this->db->insert('receipts_summary',$buyerdata);
        $this->session->unset_userdata('tin');
        $this->session->unset_userdata('vrn');
        $this->session->unset_userdata('name');
        $this->session->unset_userdata('address');
        $success="Transaction success!";
        $this->session->set_userdata('success',$success);
        unset($_POST['txtProductname']);
        redirect('pos/cashsales/index', 'refresh');
        //$this->load->view('billing/bill_definition');
        //print_r('Success..!');
        $this->session->unset_userdata('tin');
            $this->session->unset_userdata('name');
            $this->session->unset_userdata('vrn');
            $this->session->unset_userdata('address');
            $this->session->unset_userdata('telephone');
            $this->session->unset_userdata('status');
            
    }
}
        
}
//End of saving sales

}
