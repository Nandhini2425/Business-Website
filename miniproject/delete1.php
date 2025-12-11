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
$query="Delete FROM details2 WHERE Cid2 ='".$Cid2."'";
$result=mysql_query($query);
$image_url='images\img\del.jpg';
?>

<img src="<?php echo $image_url;?>" height="450px" width="100%">

<form id="registration_frm1" action="admin2.html" method="post" class="registration_frm1">            
                
<p align="center">

					<input type="submit" name=submit" value="delete">
				</p></form>
</body>
</html>
