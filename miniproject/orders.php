<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>order</title>
</head>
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

$query="insert into details values('$Cid1','$name','$address','$email','$op','$op1','$ph')";

$result=mysql_query($query);
$image_url='images\img\o1.jpg';
?>

<img src="<?php echo $image_url;?>" height="550px" width="90%">
<form name="frm1" action="order.html" method="post">

<h1 align="center"> ORDER PLACED SUCCESSFULLY...</h1>
<center>
<input type="submit" value="PLACE ORDER" name="place order"/>
</form><br></br>
<form name="frm1" action="index.html" method="post">
<input type="submit" value="CANCEL" name="CANCEL"/>
</form>
</body>
</html>