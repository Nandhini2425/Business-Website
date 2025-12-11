<html>   
<body>
<?php

if(($Cid2=$_POST['Cid2'])&&($Cid2=$_POST['Cid2']))
{

$Cid2=$_POST['Cid2'];
$cname=$_POST['cname'];
$address=$_POST['address'];
$pincode=$_POST['pincode'];
$wk=$_POST['wk'];

$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$q = mysql_query("SELECT * FROM details2 WHERE Cid2 ='".$Cid2."' AND Cid2 ='".$Cid2."'");

if($row=mysql_fetch_array($q))
{
$Cid2=$row['Cid2'];
$cname=$row['cname'];
$address=$row['address'];
$pincode=$row['pincode'];
$wk=$row['wk'];


}
else if($query_num_rows==0)
{
echo "Please Check.........";
}
}
else
{
echo "Please Check.........";
}

$image_url='images\img\sh3.jpg';
?>	


<img src="<?php echo $image_url;?>" align="right" height="550px" width="70%">


<form id="registration_form1" action="up1.php" method="post">
<p>
						<input value="<?php echo"$Cid2";?>" name="Cid2" type="text" tabindex="1" required autofocus>
	                        </p>


<p>
						<input value="<?php echo"$cname";?>" name="cname" type="text" tabindex="1" required autofocus>
	                        </p>

<p>
						<input value="<?php echo"$address";?>" name="address" type="text" tabindex="1" required autofocus>
					</p>
<p>
						<input value="<?php echo"$pincode";?>" name="pincode" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$wk";?>" name="wk" type="text" tabindex="1" required autofocus>
					</p>

						
<form name="frm2" action="admin2.html" method="post"><br><br>

<input type="submit" name="update" value="update">
</form><br>
<form name="frm1" action="index.html" method="post">
<input type="submit" name="cancel" value="cancel">					
					
</form>
</body>
</html>
