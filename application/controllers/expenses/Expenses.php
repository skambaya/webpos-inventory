<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Expenses extends CI_Controller {
    public function index(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('location');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //echo 'Expenses';
            echo $sessionlocation;
            $this->load->view('expense_definition/expenses');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

public function expense_report(){
        //echo 'Expenses';
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
              if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('expense_definition/expense_report_elevated');
            }else{$this->load->view('expense_definition/expense_report');
        }

            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//Start of open pl reports
public function pl_report(){
        //echo 'Expenses';
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
              if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
            $this->load->view('expense_definition/pl_report');
            }else{ $this->load->view('billing/bill_definition_buyer');
        }

            
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}
//Open salary report starts
public function salary_report(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('location');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //echo 'Expenses';
            echo $sessionlocation;
            $this->load->view('expense_definition/salary_report');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//Open salary report ends

//Open salary starts

public function salary(){
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('location');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //echo or load your view below
            //echo 'Expenses';
            echo $sessionlocation;
            $this->load->view('expense_definition/salary_payment');
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

}

//Open salary ends


//View pl by date starts
public function pl_by_date(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
       }else{$sessionlocation=$this->session->userdata('slocation');}
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['todate'];

            $this->db->where('trdate >=',$fromdate);
            $this->db->where('trdate <=',$todate);
            $this->db->select_sum('dr'); 
            $this->db->select_sum('cr'); 
            $this->db->from('pl');      
            $ttldr= $this->db->get()->result_array();
            //$ttlcr= $this->db->get()->result_array();
            $this->session->set_userdata('totaldr',$ttldr[0]['dr']);
            $this->session->set_userdata('totalcr',$ttldr[0]['cr']);
$this->session->set_userdata('pl',($this->session->userdata('totalcr'))-($this->session->userdata('totaldr')));
            $this->db->where('trdate >=',$fromdate);
            $this->db->where('trdate <=',$todate);
            $query=$this->db->get('pl');
            $this->db->order_by('trdate','ASC');
            $result['pllist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('expense_definition/view_pl',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of pl by date

//List expenses by date starts
public function expense_report_by_date(){
//Checking session
                $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        if($this->session->userdata('role')=="admin" or $this->session->userdata('role')=="owner"){
        $sessionlocation=$_POST['location'];
       }else{$sessionlocation=$this->session->userdata('slocation');}
        echo "Location: ". $sessionlocation;
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
                $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];

            $this->db->where('date >=',$fromdate);
             $this->db->where('date <=',$todate);
            $this->db->where('location =',$sessionlocation);
            $this->db->select_sum('amount'); 
            $this->db->from('expenses');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('totalexpenses',$ttl[0]['amount']);
             $this->db->where('date >=',$fromdate);
             $this->db->where('date <=',$todate);
            $this->db->where('location =',$sessionlocation);
            $query=$this->db->get('expenses');
            $this->db->order_by('date','ASC');
            $result['expenselist']=$query->result_array();
            $dates=("From date: ". "<div>". $fromdate . " To : ". $todate . "</div>");            
            $this->session->set_userdata('dates',$dates);
            $this->load->view('expense_definition/list_expenses',$result);
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses by date

    //Start of salaries by name
    
     public function salaries_by_name(){
//Checking session
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //$this->db->where('location =',$sessionlocation);
            $fromdate=$_POST['fromdate'];
            $todate=$_POST['todate'];
            $employee=$_POST['employee'];
            
             $this->db->where('pay_date >=',$fromdate);
             $this->db->where('pay_date <=',$todate);
             $this->db->where('employee',$employee);
            $query=$this->db->get('salary');
            if($query->num_rows()>0){
            $this->db->order_by('pay_date','ASC');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_salaries',$result);
        }else{
            echo "Salary details not found!";
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

    //End of salaries by name

    //start of Salaries all locations by date
    public function salaries_all(){
//Checking session
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //$this->db->where('location =',$sessionlocation);
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];
            
             $this->db->where('pay_date >=',$fromdate);
             $this->db->where('pay_date <=',$todate);
            $query=$this->db->get('salary');
            if($query->num_rows()>0){
            $this->db->order_by('pay_date','ASC');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_salaries',$result);
        }else{
            echo "Salary details not found!";
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }

    //end of salaries all location by date


    //List expenses all starts
public function expenses_all(){
//Checking session
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        if(null==!$sessionname And null==!$sessionid And null==!$custom_menu){
            //$this->db->where('location =',$sessionlocation);
             $fromdate=$_POST['fromdate'];
                $todate=$_POST['todate'];

            $this->db->where('date >=',$fromdate);
             $this->db->where('date <=',$todate);
            $this->db->select_sum('amount'); 
            $this->db->from('expenses');      
            $ttl= $this->db->get()->result_array();
            $this->session->set_userdata('totalexpenses',$ttl[0]['amount']);
            
             $this->db->where('date >=',$fromdate);
             $this->db->where('date <=',$todate);
            $query=$this->db->get('expenses');
            if($query->num_rows()>0){
            $this->db->order_by('date','ASC');
            $result['expenselist']=$query->result_array();
            $this->load->view('expense_definition/list_expenses',$result);
        }else{
            echo "Expense details not found!";
        }
        }
        else{
            
            session_destroy();
            print_r('Not logged in or session has expired!');
        $this->load->view('welcome_page');

        }

    }
//End of expenses all

//Start of saving expenses
public function save_expense(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    echo $id;
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        //$details=$_POST['details'];
        $this->session->set_userdata('details',$_POST['details']);
        $this->session->set_userdata('amount',$_POST['amount']);
        $this->session->set_userdata('date',$_POST['date']);
        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        $this->db->where('id',$id);
        $query=$this->db->get('expenses');
        $result=$query->result_array();

        
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $this->session->userdata('details')){
        $data=array(
                'description'=>$this->session->userdata('details'),
                'amount'=>$this->session->userdata('amount'),
                'date'=>$this->session->userdata('date'),
                'cashier'=>$cashier,
                'id'=>$id,
                'location'=>$sessionlocation
                
            );
        $pldata=array(
         'trdate'=>$this->session->userdata('date'),
         'cr'=>"",
         'dr'=>$this->session->userdata('amount'),
         'particulars'=>$this->session->userdata('details'),
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
            $this->db->insert('expenses',$data);
            $this->db->insert('pl',$pldata);
            $success="Expense saved successfully";
            $this->session->set_userdata('success',$success);
            redirect('expenses/expenses/index/', 'refresh');
            
            $this->session->unset_userdata('details');
            $this->session->unset_userdata('amount');
            $this->session->unset_userdata('date');

            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('expense_definition/expenses');
        }
 }
 //End of saving expenses
 //Start of finding salary slip
public function find_salary_slip(){
$company=$this->session->userdata('company');
$salary_data=$GLOBALS['salary_data'];

echo '<a href="/webpos/expenses/expenses/salary/"> &larr; &nbsp; </a>
        <a href="#" onclick="window.print();" class="btn btn-primary" id="print-btn">&#128438;</a>';

echo "<table style='border:1px solid; width:30%'>";
echo "<tr><td style='font-family:calibri; font-weight:700;'>SALARY SLIP </td></tr>";

echo "<tr><td style='border:1px solid;'>Company :</td><td style='border:1px solid';>"; echo $company; echo "</td></tr>";
echo "<tr><td style='border:1px solid;'>Employee :</td><td style='border:1px solid';>"; echo $GLOBALS['salary_data']['employee']; echo "</td></tr>";


echo "<table style='border:1px solid; width:30%'>";
echo "<table style='border:1px solid; width:30%'>";
echo "<tr style='background:lightblue;'><td style='border:1px solid;'> Employee Name: </td><td style='border:1px solid';>"; print_r($salary_data['employee']); echo "</td></tr>";
echo "<tr><td style='border:1px solid;'>Salary Amount :</td><td style='border:1px solid';>"; print_r($salary_data['salary_amount']); echo "</td></tr>";
echo "<tr style='background:lightblue;'><td style='border:1px solid;'>Paid on date  :</td><td style='border:1px solid';>"; print_r($salary_data['pay_date']); echo "</td></tr>";
echo "<tr><td style='border:1px solid;'>Paid By       :</td><td style='border:1px solid';>"; print_r($salary_data['paid_by']); echo "</td></tr>";
echo "<tr style='background:lightblue;'><td style='border:1px solid;'>From Branch   :</td><td style='border:1px solid';>"; print_r($salary_data['paid_from']); echo "</td></tr>";

echo "<tr><td style='border:1px solid;'>-</td><td style='border:1px solid';>"; echo "-"; echo "</td></tr>";

echo "<tr style='background:lightblue;'><td style='border:1px solid;'>HR sign   </td><td style='border:1px solid';>"; echo "Employee Sign"; echo "</td></tr>";

echo "<tr><td style='border:1px solid;'>............................</td><td style='border:1px solid';>"; echo "............................."; echo "</td></tr>";
echo "</table>";
    //redirect('expenses/expenses/salary/', 'refresh');



}

 //End of finding salary slip

 //Start of saving salary
public function save_salary(){
    $this->session->unset_userdata('success');
    $id=date('Now').time();
    
        $sessionname=$this->session->userdata('sname');
        $sessionid=$this->session->userdata('sid');
        $custom_menu=$this->session->userdata('smenu');
        $sessionlocation=$this->session->userdata('slocation');
        //$details=$_POST['details'];
        $this->session->set_userdata('details',$_POST['details']);
        $this->session->set_userdata('amount',$_POST['amount']);
        $this->session->set_userdata('date',$_POST['date']);
        //$amount=$_POST['amount'];
        //$date=$_POST['date'];
        //$id=$_POST['details'].$_POST['amount'].$_POST['date'].$sessionname;
        $cashier= $sessionname;
        $this->db->where('id',$id);
        $query=$this->db->get('salary');
        $result=$query->result_array();

        
            if(null==!$sessionname And null==!$sessionid And null==!$custom_menu And $this->session->userdata('details')){
        $data=array(
                'employee'=>$this->session->userdata('details'),
                'salary_amount'=>$this->session->userdata('amount'),
                'pay_date'=>$this->session->userdata('date'),
                'paid_by'=>$cashier,
                'paid_from'=>$sessionlocation
                
            );
        $GLOBALS['salary_data'] = $data;
        $pldata=array(
         'trdate'=>$this->session->userdata('date'),
         'cr'=>"",
         'dr'=>$this->session->userdata('amount'),
         'particulars'=>"Salary - ".$this->session->userdata('details'),
         'cashier'=>$sessionname,
         'location'=>$sessionlocation
);
        //checking duplicate entry
        $this->db->where('employee',$this->session->userdata('details'));
        $this->db->where('pay_date',$this->session->userdata('date'));
        $query=$this->db->get('salary');
        if($query->num_rows()>0){
            $success="Duplicate payment, rejected!";
            $this->session->set_userdata('success',$success);
            redirect('expenses/expenses/salary/', 'refresh');
        }else{
         $this->db->insert('salary',$data);
            $this->db->insert('pl',$pldata);
            $success="Salary payment successful";
            $this->session->set_userdata('success',$success);
            $this->find_salary_slip();            
            $this->session->unset_userdata('details');
            $this->session->unset_userdata('amount');
            $this->session->unset_userdata('date');

        }

            
            //redirect('expenses/expenses/salary/', 'refresh');


            //$this->load->view('expense_definition/expenses');
            //echo 'New payment '.'"'.$this->session->userdata('details') .'" '.' added!';
            

 }else{
     $this->load->view('expense_definition/salary_payment');
        }
 }
 //End of saving salary
        
}

