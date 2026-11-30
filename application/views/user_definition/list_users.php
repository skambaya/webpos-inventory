<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>

<!DOCTYPE html>
<html>
<head>
  <script language="javascript">
/* Toggle between adding and removing the "responsive" class to navbar when the user clicks on the icon */
function myFunction() {
  var x = document.getElementById("myTopnav");
  if (x.className === "navbar") {
    x.className += " responsive";
  } else {
    x.className = "navbar";
  }
}
</script>
  <script>
    function clearForm(){
      document.getElementById('userdefinition').reset();
    }
  </script>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Users List</title>
  <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/listing.css'?>">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url().'/assets/navigation.css'?>">
  <style>
  	
  </style>
</head>
<body>

<!-- Navigation Bar -->
<div class="navbar" id="myTopnav">
<button class="logout" onclick="location.href='<?php echo base_url().'customers/login/log_out/'?>'">Log Out/Home</button>
	
  <!--<h3>POS Functions</h3>
  <a href="#">Point of sale</a>
  <a href="#">Invoices</a>  
  <a href="#">Purchase entry</a>
  <a href="#">Goods return</a>
  <a href="#">Manage products</a>
  <a href="#">Manage customers</a>
  <h3>Report functions</h3>
  <a href="#">Sales report</a>
  <a href="#">Purchases report</a>
  <a href="#">Stock report</a>
  <h3>Day End Processes</h3>
  <a href="#">Banking</a>
  <a href="#">Day-End</a>
  <h3>System settings</h3>
  <a href="#">Printer settings</a>
  <a href="#">Security settings</a>
  <a href="#">Users definition</a>
  <a href="javascript:void(0);" class="icon" onclick="myFunction()">
    &#9776;
  </a>-->
  <?php print_r($this->session->userdata('smenu'));  ?>

</div>

<!-- Content Section -->
<div class="container">
	<?php echo heading('Users List',3); ?>
<div style="overflow-x:auto;">
	<table>
		<tr>
			<th>id</th>
<th>full name</th>
<th>email</th>
<th>log-in name</th>
<th>role</th>
<th>status</th>
<th>location</th>
<th>action</th>
		</tr>
     <?php 
     echo '<pre>';
     //print_r($productlist['0']); 
     echo '</pre>';
     foreach($productlist as $key =>$value){
          	echo "<tr>
      <td>".$value['uid']."</td>
     	<td>".$value['fullname']."</td>
     	<td>".$value['email']."</td>
     	<td>".$value['username']."</td>
     	<td>".$value['role']."</td>
     	<td>".$value['status']."</td>
     	<td>".$value['location']."</td>
      <td style=text-align:left>"."  ".'<a href="/webpos/user/login/delete_user/'.$value['uid'].'">'.'Delete'.'</a>'. "</td> 
     	</tr>";
     }
     ?>
     </table>
</div>
    </div>

<!-- JavaScript to toggle responsive class on navigation bar -->
<script>
function myFunction() {
  var x = document.getElementById("myNavbar");
  if (x.className === "navbar") {
    x.className += " responsive
