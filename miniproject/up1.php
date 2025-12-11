<html>
<body>
    
                                               
<?php 

$Cid2=$_POST['Cid2'];
$cname=$_POST['cname'];
$address=$_POST['address'];
$pincode=$_POST['pincode'];
$wk=$_POST['wk'];

$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);
$query="UPDATE details2 SET Cid2 ='".$Cid2."',cname ='".$cname."',address ='".$address."',pincode ='".$pincode."',wk ='".$wk."' WHERE Cid2 ='".$Cid2."'";
$result=mysql_query($query);
echo"<p>&nbsp;</p>"; 
echo"<p>&nbsp;</p>"; 

$image_url='images\img\up1.jpg';
?>	


<img src="<?php echo $image_url;?>"  height="400px" width="100%">

 
<h1 align="center">PROFILE UPDATED SUCCESSFULLY ...</h1>
                     

<form id="registration_form" action="admin2.html" method="post" class="registration_form">            
                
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
