<?php
//print("Fasi ya dwasi");
include("config.php");
if(isset($_POST['input'])){
$input=$_POST['input'];
//echo $input;
//$query="SELECT * FROM searchperson WHERE name LIKE '{$input}%'";
$query="SELECT * FROM searchperson WHERE id = '{$input}'";
$result=mysqli_query($con,$query);
if(mysqli_num_rows($result)>0){
	?>

<table class="table table-bordered table-striped mt-4">
	<thead>
		<tr>
        <th>id</th>
        <th>name</th>
        <th>age</th>
        <th>country</th>
        <th>email</th>
        <th>occupation</th>
		</tr>
	</thead>
        <tbody>

          <!--
        	<?php
               while($row=mysqli_fetch_array($result)){
              	$id=$row['id'];
              	$name=$row['name'];
              	$age=$row['age'];
              	$country=$row['country'];
              	$email=$row['email'];
              	$occupation=$row['occupation'];

              	?> -->
                
                <tr>
                	<td><?php echo $id; ?></td>
                	<td><?php echo $name; ?></td>
                	<td><?php echo $age; ?></td>
                	<td><?php echo $country; ?></td>
                	<td><?php echo $email; ?></td>
                	<td><?php echo $occupation; ?></td>
                </tr>




              	<?php

              	echo "Barcode: " . $id;
              	echo "<br>";
              	echo "name: " . $name;
              	echo "<br>";
              	echo "age: " . $age;
              	echo "<br>";
              	echo "country: " . $country;
              	echo "<br>";
              	echo "email: " . $email;
              	echo "<br>";
              	echo "occupation: " . $occupation;

                $myitemname=$name;


              }
        	 ?>
        </tbody>
</table>         <?php

                 $myVarName=array($name,$age);
                $thename=$name;
                $GLOBALS['z'] = $myVarName[0];
                $GLOBALS['y'] = $myVarName[1];
                   ?>
                 <?php echo "<pre>";?>
                 <?php print_r($myVarName);?>
                 <?php if(isset($myVarName)){echo "Is set okay"; $GLOBALS['z'];  } ?>
                 <?php echo $GLOBALS['z']; ?>
                 <script>
                  var hehe="<?php print_r($GLOBALS['z']); ?>";
                   alert(hehe);
                   var itemName=hehe;
                 </script>
                 
                  
                  

 
    


<?php
    
	

}else{
	echo "<div class='text-danger text-center mt-3'>No data!</div>";
}
}
?>