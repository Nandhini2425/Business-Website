<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>order</title>
</head>
<body>


<?php

$Cid2=$_POST['Cid2'];
$cname=$_POST['cname'];
$address=$_POST['add'];
$pincode=$_POST['pincode'];
$wk=$_POST['wk'];

$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$query="insert into details2 values('$Cid2','$cname','$address','$pincode','$wk')";

$result=mysql_query($query);

$image_url='images\img\o2.jpg';
?>


<form name="frm1" action="drs.html" method="post">
<img src="<?php echo $image_url;?>" height="550px" width="100%">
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
