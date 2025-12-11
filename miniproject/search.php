<html>
<head>
 
<style>
table {
  border-collapse: collapse;
  width: 100%;
}

td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #D6EEEE;
}
</style>

</head>  
<body>
<?php


if(($Cid1=$_POST['Cid1'])&&($Cid1=$_POST['Cid1']))
{



$Cid1=$_POST['Cid1'];
$name=$_POST['name'];
$address=$_POST['address'];
$email=$_POST['email'];
$op=$_POST['op'];
$op1=$_POST['op1'];
$ph=$_POST['ph'];



$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$q = mysql_query("SELECT * FROM details where Cid1 ='".$Cid1."'AND Cid1 ='".$Cid1."'");

if($row=mysql_fetch_array($q))
{


	
$Cid1=$row['Cid1'];
$name=$row['name'];
$address=$row['address'];
$email=$row['email'];
$op=$row['op'];
$op1=$row['op1'];
$ph=$row['ph'];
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
$image_url='images\img\sh1.jpg';
?>	


<img src="<?php echo $image_url;?>" align="right" height="500px" width="70%">

<form id="registration_form1" action="up.php" method="post">
<p>
						<input value="<?php echo"$Cid1";?>" name="Cid1" type="text" tabindex="1" required autofocus>
	                        </p>


<p>
						<input value="<?php echo"$name";?>" name="name" type="text" tabindex="1" required autofocus>
	                        </p>

<p>
						<input value="<?php echo"$address";?>" name="address" type="text" tabindex="1" required autofocus>
					</p>
<p>
						<input value="<?php echo"$email";?>" name="email" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$op";?>" name="op" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$op1";?>" name="op1" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$ph";?>" name="ph" type="text" tabindex="1" required autofocus>
					</p>
				
<form name="frm1" action="admin2.html" method="post"><br><br>
<input type="submit" value="UPDATE" name="update"/>
</form><br>
<form name="frm1" action="index.html" method="post">
<input type="submit" value="CANCEL" name="cancel"/>    
</body>
</html>
