<html>
<body>
    
                                               
<?php 

$Cid1=$_POST['Cid1'];
$name=$_POST['name'];
$address=$_POST['address'];
$email=$_POST['email'];
$op=$_POST['op'];
$op1=$_POST['op1'];
$ph=$_POST['ph'];

$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);
$query="UPDATE details SET Cid1 ='".$Cid1."',name ='".$name."',address ='".$address."',email ='".$email."',op ='".$op."',op1 ='".$op1."',ph ='".$ph."' WHERE Cid1 ='".$Cid1."'";
$result=mysql_query($query);
echo"<p>&nbsp;</p>"; 
echo"<p>&nbsp;</p>"; 

$image_url='images\img\up.jpg';
?>	


<img src="<?php echo $image_url;?>"  height="400px" width="100%">

 
<h1 align="center"> PROFILE UPDATED SUCCESSFULLY ...</h1>

                     
<form id="registration_form1" action="admin2.html" method="post" class="registration_form">            
                
<p align="center">
					<input type="submit" value="Back" id="register-submit">
				</p></form>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>

              
    

</body>
</html>
