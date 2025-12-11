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
$query="Delete FROM details WHERE Cid1 ='".$Cid1."'";
$result=mysql_query($query);
$image_url='images\img\deleted.jpg';
?>

<img src="<?php echo $image_url;?>" height="550px" width="90%">

<h1 align="center"> PROFILE DELETED SUCCESSFULLY...</h1>

<form id="registration_form1" action="admin2.html" method="post" class="registration_form1">            
                
<p align="center">

					<input type="submit" name=submit" value="delete">
				</p></form>
<p>&nbsp;</p>
</body>
</html>
